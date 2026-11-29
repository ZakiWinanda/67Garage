import os
import sys
import urllib.request

from config import BASE_URL, BlackBoxReporter, create_driver
from test_iterasi_1 import run_iterasi_1
from test_iterasi_2 import run_iterasi_2


def check_server_running() -> bool:
    try:
        with urllib.request.urlopen(BASE_URL, timeout=5) as resp:
            return resp.status == 200
    except Exception:
        return False


def main():
    print("=" * 72)
    print("  67 GARAGE — BLACK BOX TESTING OTOMATIS (SELENIUM)")
    print(f"  Target URL: {BASE_URL}")
    print("=" * 72)

    if not check_server_running():
        print(f"\n[ERROR] Server Laravel tidak merespons di {BASE_URL}.")
        print("Pastikan 'php artisan serve' dan MySQL XAMPP sudah dijalankan terlebih dahulu.")
        sys.exit(1)

    reporter = BlackBoxReporter()
    driver = create_driver()

    try:
        run_iterasi_1(driver, reporter)
        run_iterasi_2(driver, reporter)
    finally:
        driver.quit()

    report_path = os.path.join(os.path.dirname(__file__), "BLACKBOX_REPORT.md")
    reporter.save_markdown(report_path)

    total = len(reporter.records)
    passed = sum(1 for r in reporter.records if r.status == "PASS")
    failed = total - passed

    print("\n" + "=" * 72)
    print(f"  RINGKASAN HASIL PENGUJIAN: {passed}/{total} PASS | {failed} FAIL")
    print(f"  Laporan tersimpan di: {report_path}")
    print("=" * 72)

    sys.exit(0 if failed == 0 else 1)


if __name__ == "__main__":
    main()
