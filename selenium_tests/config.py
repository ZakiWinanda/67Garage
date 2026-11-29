import os
import time
import struct
import zlib
from dataclasses import dataclass, field
from typing import List
from selenium import webdriver
from selenium.webdriver.chrome.options import Options
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC


BASE_URL = os.getenv("APP_URL", "http://127.0.0.1:8000")

CUSTOMER_EMAIL = os.getenv("TEST_CUSTOMER_EMAIL", "user@67garage.id")
CUSTOMER_PASSWORD = os.getenv("TEST_CUSTOMER_PASSWORD", "User@67Garage")

ADMIN_EMAIL = os.getenv("TEST_ADMIN_EMAIL", "admin@67garage.id")
ADMIN_PASSWORD = os.getenv("TEST_ADMIN_PASSWORD", "Admin@67Garage")

FIXTURES_DIR = os.path.join(os.path.dirname(__file__), "fixtures")
TEST_IMAGE_PATH = os.path.join(FIXTURES_DIR, "test_image.png")
INVALID_FILE_PATH = os.path.join(FIXTURES_DIR, "invalid_file.txt")


def ensure_test_image() -> str:
    """Create a valid 100x100 PNG test fixture without external dependencies."""
    os.makedirs(FIXTURES_DIR, exist_ok=True)
    if os.path.exists(TEST_IMAGE_PATH):
        return TEST_IMAGE_PATH

    width, height = 100, 100
    raw_data = b"".join(b"\x00" + b"\xfa\xcc\x15" * width for _ in range(height))

    def png_chunk(chunk_type: bytes, data: bytes) -> bytes:
        chunk = chunk_type + data
        return struct.pack("!I", len(data)) + chunk + struct.pack("!I", zlib.crc32(chunk) & 0xFFFFFFFF)

    ihdr = struct.pack("!IIBBBBB", width, height, 8, 2, 0, 0, 0)
    png_bytes = (
        b"\x89PNG\r\n\x1a\n"
        + png_chunk(b"IHDR", ihdr)
        + png_chunk(b"IDAT", zlib.compress(raw_data))
        + png_chunk(b"IEND", b"")
    )
    with open(TEST_IMAGE_PATH, "wb") as f:
        f.write(png_bytes)
    return TEST_IMAGE_PATH


def ensure_invalid_txt_file() -> str:
    """Create a non-image .txt fixture for Invalid Partition file upload tests."""
    os.makedirs(FIXTURES_DIR, exist_ok=True)
    if not os.path.exists(INVALID_FILE_PATH):
        with open(INVALID_FILE_PATH, "w", encoding="utf-8") as f:
            f.write("Ini bukan file gambar valid untuk pengujian Equivalence Partitioning.\n")
    return INVALID_FILE_PATH


def create_driver(headless: bool = None) -> webdriver.Chrome:
    """Create a Chrome WebDriver instance using Selenium Manager."""
    if headless is None:
        headless = os.getenv("HEADLESS", "0") == "1"

    options = Options()
    if headless:
        options.add_argument("--headless=new")
    options.add_argument("--window-size=1366,900")
    options.add_argument("--disable-gpu")
    options.add_argument("--no-sandbox")
    options.add_argument("--disable-dev-shm-usage")
    options.add_experimental_option(
        "prefs",
        {
            "profile.default_content_setting_values.geolocation": 1,
        },
    )

    driver = webdriver.Chrome(options=options)
    driver.implicitly_wait(5)
    return driver


def wait_visible(driver, by, value, timeout=10):
    return WebDriverWait(driver, timeout).until(EC.visibility_of_element_located((by, value)))


def wait_clickable(driver, by, value, timeout=10):
    return WebDriverWait(driver, timeout).until(EC.element_to_be_clickable((by, value)))


def safe_click(driver, element):
    driver.execute_script("arguments[0].scrollIntoView({block: 'center'});", element)
    time.sleep(0.2)
    try:
        element.click()
    except Exception:
        driver.execute_script("arguments[0].click();", element)


def login_as(driver, email: str, password: str):
    driver.get(f"{BASE_URL}/login")
    email_el = wait_visible(driver, By.ID, "email")
    email_el.clear()
    email_el.send_keys(email)

    pw_el = driver.find_element(By.ID, "password")
    pw_el.clear()
    pw_el.send_keys(password)

    safe_click(driver, driver.find_element(By.ID, "loginBtn"))
    WebDriverWait(driver, 10).until(lambda d: "/login" not in d.current_url)


def logout(driver):
    """Logout cleanly regardless of whether currently on customer or admin layout."""
    try:
        btn = driver.find_elements(By.ID, "topbarLogout")
        if btn:
            safe_click(driver, btn[0])
            WebDriverWait(driver, 10).until(lambda d: "/login" in d.current_url or d.current_url.rstrip("/") == BASE_URL)
            return
        logout_forms = driver.find_elements(By.CSS_SELECTOR, "form[action$='/logout'] button[type='submit']")
        if logout_forms:
            safe_click(driver, logout_forms[0])
            WebDriverWait(driver, 10).until(lambda d: "/login" in d.current_url or d.current_url.rstrip("/") == BASE_URL)
            return
    except Exception:
        pass
    driver.delete_all_cookies()


@dataclass
class TestRecord:
    uc_id: str
    feature_code: str
    use_case: str
    partition: str      # Valid Partition / Invalid Partition
    test_input: str     # Data uji representatif
    expected: str
    actual: str
    status: str         # PASS / FAIL


@dataclass
class BlackBoxReporter:
    records: List[TestRecord] = field(default_factory=list)

    def record(
        self,
        uc_id: str,
        feature_code: str,
        use_case: str,
        partition: str,
        test_input: str,
        expected: str,
        actual: str,
        passed: bool,
    ):
        status = "PASS" if passed else "FAIL"
        self.records.append(TestRecord(uc_id, feature_code, use_case, partition, test_input, expected, actual, status))
        icon = "[PASS]" if passed else "[FAIL]"
        print(f"  {icon} {uc_id} ({feature_code}) [{partition}] - {use_case}")
        if not passed:
            print(f"         Input   : {test_input}")
            print(f"         Expected: {expected}")
            print(f"         Actual  : {actual}")

    def save_markdown(self, output_path: str):
        passed_count = sum(1 for r in self.records if r.status == "PASS")
        valid_count = sum(1 for r in self.records if "Valid" in r.partition and "Invalid" not in r.partition)
        invalid_count = sum(1 for r in self.records if "Invalid" in r.partition)
        total = len(self.records)
        lines = [
            "# Laporan Hasil Black Box Testing — Metode Equivalence Partitioning (Selenium)",
            "",
            f"- **Target Aplikasi**: `{BASE_URL}`",
            f"- **Metode Pengujian**: Black Box Testing (*Equivalence Partitioning*)",
            f"- **Total Kasus Uji**: {total} ({valid_count} *Valid Partition*, {invalid_count} *Invalid Partition*)",
            f"- **Berhasil (PASS)**: {passed_count}",
            f"- **Gagal (FAIL)**: {total - passed_count}",
            "",
            "| No | Kode UC | Kode Fitur | Nama Use Case | Kelas Partisi | Data Uji (Input) | Hasil yang Diharapkan | Hasil Aktual | Status |",
            "|---:|---|---|---|---|---|---|---|---|",
        ]
        for idx, r in enumerate(self.records, 1):
            clean = lambda s: str(s).replace("|", "-").replace("\n", " ").strip()
            lines.append(
                f"| {idx} | {clean(r.uc_id)} | {clean(r.feature_code)} | {clean(r.use_case)} | {clean(r.partition)} | {clean(r.test_input)} | {clean(r.expected)} | {clean(r.actual)} | **{r.status}** |"
            )
        with open(output_path, "w", encoding="utf-8") as f:
            f.write("\n".join(lines) + "\n")
