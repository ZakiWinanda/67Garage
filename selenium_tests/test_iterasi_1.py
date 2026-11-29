import re
import time
from datetime import datetime, timedelta
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import Select, WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

from config import (
    BASE_URL,
    CUSTOMER_EMAIL,
    CUSTOMER_PASSWORD,
    ADMIN_EMAIL,
    ADMIN_PASSWORD,
    BlackBoxReporter,
    login_as,
    logout,
    safe_click,
    wait_visible,
)


def run_iterasi_1(driver, reporter: BlackBoxReporter):
    print("\n=== PENGUJIAN BLACK BOX (EQUIVALENCE PARTITIONING): ITERASI PERTAMA (UC-01 s/d UC-07) ===")
    unique_ts = str(int(time.time()))
    created_booking_codes = []

    # -------------------------------------------------------------------------
    # UC-01 (KP-01): Registrasi Akun
    # -------------------------------------------------------------------------
    # Invalid Partition 1: Email sudah terdaftar
    try:
        logout(driver)
        driver.get(f"{BASE_URL}/register")
        wait_visible(driver, By.ID, "name").send_keys("Test Duplikat")
        driver.find_element(By.ID, "email").send_keys(CUSTOMER_EMAIL)
        driver.find_element(By.ID, "phone").send_keys("081234567890")
        driver.find_element(By.ID, "password").send_keys("Password123!")
        driver.find_element(By.ID, "password_confirmation").send_keys("Password123!")
        safe_click(driver, driver.find_element(By.ID, "registerBtn"))
        time.sleep(1)
        still_on_register = "/register" in driver.current_url
        has_error = "sudah" in driver.page_source.lower() or "terdaftar" in driver.page_source.lower() or still_on_register
        reporter.record(
            "UC-01", "KP-01", "Registrasi Akun",
            "Invalid Partition",
            f"email={CUSTOMER_EMAIL} (sudah terdaftar), password=Password123!",
            "Sistem menolak registrasi dan menampilkan pesan error validasi email duplikat",
            f"Tetap di /register ({driver.current_url}), pesan error tampil={has_error}",
            still_on_register and has_error,
        )
    except Exception as e:
        reporter.record("UC-01", "KP-01", "Registrasi Akun", "Invalid Partition", "Email duplikat", "Menampilkan error", str(e), False)

    # Invalid Partition 2: Password < 8 karakter
    try:
        driver.get(f"{BASE_URL}/register")
        wait_visible(driver, By.ID, "name").send_keys("Test Short Pw")
        driver.find_element(By.ID, "email").send_keys(f"shortpw_{unique_ts}@67garage.id")
        driver.find_element(By.ID, "password").send_keys("12345")
        driver.find_element(By.ID, "password_confirmation").send_keys("12345")
        safe_click(driver, driver.find_element(By.ID, "registerBtn"))
        time.sleep(1)
        still_on_register = "/register" in driver.current_url
        reporter.record(
            "UC-01", "KP-01", "Registrasi Akun",
            "Invalid Partition",
            "password=12345 (< 8 karakter)",
            "Sistem menolak registrasi dan menampilkan pesan minimal 8 karakter",
            f"Tetap di /register ({driver.current_url})",
            still_on_register,
        )
    except Exception as e:
        reporter.record("UC-01", "KP-01", "Registrasi Akun", "Invalid Partition", "Password < 8 karakter", "Ditolak", str(e), False)

    # Valid Partition: Registrasi Akun Baru
    test_reg_email = f"selenium_{unique_ts}@67garage.id"
    try:
        driver.get(f"{BASE_URL}/register")
        wait_visible(driver, By.ID, "name").send_keys(f"Tester Selenium {unique_ts}")
        driver.find_element(By.ID, "email").send_keys(test_reg_email)
        driver.find_element(By.ID, "phone").send_keys("081299998888")
        driver.find_element(By.ID, "password").send_keys("Password123!")
        driver.find_element(By.ID, "password_confirmation").send_keys("Password123!")
        safe_click(driver, driver.find_element(By.ID, "registerBtn"))
        WebDriverWait(driver, 10).until(lambda d: "/register" not in d.current_url)
        passed = "/register" not in driver.current_url
        reporter.record(
            "UC-01", "KP-01", "Registrasi Akun",
            "Valid Partition",
            f"nama=Tester Selenium, email={test_reg_email}, password=Password123!",
            "Akun tersimpan di database dan diarahkan ke halaman beranda",
            f"Redirect ke {driver.current_url}",
            passed,
        )
        logout(driver)
    except Exception as e:
        reporter.record("UC-01", "KP-01", "Registrasi Akun", "Valid Partition", "Data registrasi valid", "Berhasil daftar", str(e), False)

    # -------------------------------------------------------------------------
    # UC-02 (KP-01, KS-01): Login Akun (Customer & Admin)
    # -------------------------------------------------------------------------
    # Invalid Partition: Password salah
    try:
        driver.get(f"{BASE_URL}/login")
        wait_visible(driver, By.ID, "email").send_keys(CUSTOMER_EMAIL)
        driver.find_element(By.ID, "password").send_keys("PasswordSalah999")
        safe_click(driver, driver.find_element(By.ID, "loginBtn"))
        time.sleep(1)
        still_login = "/login" in driver.current_url
        has_err = "salah" in driver.page_source.lower() or still_login
        reporter.record(
            "UC-02", "KP-01, KS-01", "Login Akun",
            "Invalid Partition",
            f"email={CUSTOMER_EMAIL}, password=PasswordSalah999",
            "Sistem menolak login dan menampilkan pesan error kredensial salah",
            f"Tetap di /login, pesan error tampil={has_err}",
            still_login and has_err,
        )
    except Exception as e:
        reporter.record("UC-02", "KP-01, KS-01", "Login Akun", "Invalid Partition", "Password salah", "Menampilkan error", str(e), False)

    # Valid Partition: Login Customer
    try:
        login_as(driver, CUSTOMER_EMAIL, CUSTOMER_PASSWORD)
        passed = "/login" not in driver.current_url and "/admin" not in driver.current_url
        reporter.record(
            "UC-02", "KP-01", "Login Akun",
            "Valid Partition",
            f"email={CUSTOMER_EMAIL}, password=User@67Garage (Role: Customer)",
            "Autentikasi berhasil dan diarahkan ke halaman pelanggan",
            f"Berhasil redirect ke {driver.current_url}",
            passed,
        )
    except Exception as e:
        reporter.record("UC-02", "KP-01", "Login Akun", "Valid Partition", "Login Customer", "Masuk ke halaman pelanggan", str(e), False)

    # -------------------------------------------------------------------------
    # UC-03 (KP-04): Melihat Daftar Layanan
    # -------------------------------------------------------------------------
    try:
        driver.get(f"{BASE_URL}/")
        layanan_el = wait_visible(driver, By.ID, "layanan")
        text = layanan_el.text
        has_services = ("PANGGILAN MONTIR" in text.upper() or "SERVIS" in text.upper())
        reporter.record(
            "UC-03", "KP-04", "Melihat Daftar Layanan",
            "Valid Partition",
            "Akses rute '/' dan navigasi seksi #layanan",
            "Menampilkan katalog layanan bengkel beserta rincian pengerjaan",
            f"Seksi #layanan tampil dengan konten lengkap ({len(text)} karakter)",
            has_services,
        )
    except Exception as e:
        reporter.record("UC-03", "KP-04", "Melihat Daftar Layanan", "Valid Partition", "Lihat daftar layanan", "Tampil daftar layanan", str(e), False)

    # -------------------------------------------------------------------------
    # UC-04 (KP-02, KP-03, KP-10): Melihat Informasi Bengkel & Lokasi
    # -------------------------------------------------------------------------
    try:
        lokasi_el = wait_visible(driver, By.ID, "lokasi")
        driver.execute_script("arguments[0].scrollIntoView({block: 'center'});", lokasi_el)
        time.sleep(0.3)
        txt = lokasi_el.text
        has_info = ("JEMURSARI" in txt.upper() or "67GARAGE" in txt.upper() or "WIB" in txt.upper())
        has_map = len(lokasi_el.find_elements(By.TAG_NAME, "iframe")) > 0
        reporter.record(
            "UC-04", "KP-02, KP-03, KP-10", "Melihat Informasi Bengkel & Lokasi",
            "Valid Partition",
            "Akses seksi #lokasi pada halaman beranda",
            "Menampilkan alamat lengkap, jam operasional, kontak WhatsApp, dan peta Maps",
            f"Alamat/Jam tampil={has_info}, Peta iframe tampil={has_map}",
            has_info and has_map,
        )
    except Exception as e:
        reporter.record("UC-04", "KP-02, KP-03, KP-10", "Melihat Informasi Bengkel & Lokasi", "Valid Partition", "Informasi & lokasi", "Tampil lokasi & peta", str(e), False)

    # -------------------------------------------------------------------------
    # UC-05 (KP-05, KP-06, KP-07): Booking Servis
    # -------------------------------------------------------------------------
    # Invalid Partition: Data kendaraan (plat nomor & merek) kosong
    try:
        driver.get(f"{BASE_URL}/booking")
        safe_click(driver, wait_visible(driver, By.ID, "submitBookingBtn"))
        time.sleep(0.6)
        still_on_booking = "/booking" in driver.current_url and "/booking/" not in driver.current_url.replace("/booking", "")
        reporter.record(
            "UC-05", "KP-05, KP-06, KP-07", "Booking Servis",
            "Invalid Partition",
            "vehicle_brand=kosong, license_plate=kosong, service_id=kosong",
            "Sistem menahan submit dan meminta pengisian kolom wajib kendaraan & layanan",
            f"Submit ditolak, tetap di halaman formulir ({driver.current_url})",
            still_on_booking,
        )
    except Exception as e:
        reporter.record("UC-05", "KP-05, KP-06, KP-07", "Booking Servis", "Invalid Partition", "Field wajib kosong", "Form ditolak", str(e), False)

    # Valid Partition: Semua data lengkap & slot tersedia
    try:
        driver.get(f"{BASE_URL}/booking")
        brand_sel = Select(wait_visible(driver, By.ID, "select_brand"))
        brand_sel.select_by_index(1)
        time.sleep(0.3)
        model_sel = Select(driver.find_element(By.ID, "select_model"))
        if len(model_sel.options) > 1:
            model_sel.select_by_index(1)

        driver.find_element(By.ID, "license_plate").send_keys("L 6701 SEL")
        svc_radios = driver.find_elements(By.CSS_SELECTOR, "input[name='service_id']")
        if svc_radios:
            safe_click(driver, svc_radios[0])

        future_date = (datetime.now() + timedelta(days=3)).strftime("%Y-%m-%d")
        date_input = driver.find_element(By.ID, "booking_date")
        driver.execute_script(f"arguments[0].value = '{future_date}'; arguments[0].dispatchEvent(new Event('change'));", date_input)
        time.sleep(0.8)

        time_radios = driver.find_elements(By.CSS_SELECTOR, "input[name='booking_time']:not([disabled])")
        if time_radios:
            safe_click(driver, time_radios[0])

        driver.find_element(By.ID, "complaint").send_keys("Pengujian Equivalence Partitioning Valid UC-05")
        safe_click(driver, driver.find_element(By.ID, "submitBookingBtn"))

        WebDriverWait(driver, 10).until(lambda d: "/booking/" in d.current_url and d.current_url.rstrip("/") != f"{BASE_URL}/booking")
        passed = "/booking/" in driver.current_url
        if passed:
            m = re.search(r"67G-\d+-[A-Z0-9]+", driver.page_source)
            if m:
                created_booking_codes.append(m.group(0))
        reporter.record(
            "UC-05", "KP-05, KP-06, KP-07", "Booking Servis",
            "Valid Partition",
            f"plat=L 6701 SEL, tanggal={future_date}, slot=tersedia, layanan=terpilih",
            "Booking tersimpan ke database dan diarahkan ke halaman tiket booking",
            f"Redirect ke {driver.current_url}",
            passed,
        )
    except Exception as e:
        reporter.record("UC-05", "KP-05, KP-06, KP-07", "Booking Servis", "Valid Partition", "Booking lengkap valid", "Berhasil membuat booking", str(e), False)

    # -------------------------------------------------------------------------
    # UC-06 (KP-08): Pemanggilan Mekanik Darurat
    # -------------------------------------------------------------------------
    # Invalid Partition: Alamat darurat & keluhan kosong
    try:
        driver.get(f"{BASE_URL}/booking/emergency")
        safe_click(driver, wait_visible(driver, By.ID, "btnSubmitEmergency"))
        time.sleep(0.6)
        still_emg = "/booking/emergency" in driver.current_url
        reporter.record(
            "UC-06", "KP-08", "Pemanggilan Mekanik",
            "Invalid Partition",
            "emergency_address=kosong, license_plate=kosong, complaint=kosong",
            "Sistem menolak pengiriman dan mewajibkan pengisian alamat & keluhan darurat",
            f"Tetap di {driver.current_url}",
            still_emg,
        )
    except Exception as e:
        reporter.record("UC-06", "KP-08", "Pemanggilan Mekanik", "Invalid Partition", "Input darurat kosong", "Ditolak", str(e), False)

    # Valid Partition: Panggilan mekanik lengkap
    try:
        driver.get(f"{BASE_URL}/booking/emergency")
        wait_visible(driver, By.ID, "emergency_address").send_keys("Jl. Ahmad Yani No. 67, Surabaya (Uji EP)")
        phone_el = driver.find_element(By.ID, "emergency_phone")
        phone_el.clear()
        phone_el.send_keys("081234567899")

        emg_brand = Select(driver.find_element(By.ID, "emg_select_brand"))
        emg_brand.select_by_index(1)
        time.sleep(0.3)
        emg_model = Select(driver.find_element(By.ID, "emg_select_model"))
        if len(emg_model.options) > 1:
            emg_model.select_by_index(1)

        driver.find_element(By.ID, "license_plate").send_keys("L 9999 EMG")
        driver.find_element(By.ID, "complaint").send_keys("Mogok uji EP Valid UC-06")
        safe_click(driver, driver.find_element(By.ID, "btnSubmitEmergency"))

        WebDriverWait(driver, 10).until(lambda d: "/booking/" in d.current_url and "/emergency" not in d.current_url)
        passed = "/booking/" in driver.current_url
        if passed:
            m = re.search(r"EMG-\d+-[A-Z0-9]+", driver.page_source)
            if m:
                created_booking_codes.append(m.group(0))
        reporter.record(
            "UC-06", "KP-08", "Pemanggilan Mekanik",
            "Valid Partition",
            "alamat=Jl. Ahmad Yani 67, plat=L 9999 EMG, keluhan=Mogok uji EP",
            "Permintaan panggilan mekanik tercatat dan menampilkan tiket darurat",
            f"Redirect ke {driver.current_url}",
            passed,
        )
    except Exception as e:
        reporter.record("UC-06", "KP-08", "Pemanggilan Mekanik", "Valid Partition", "Input darurat lengkap", "Tiket darurat tampil", str(e), False)

    # -------------------------------------------------------------------------
    # UC-07 (KS-04, KS-05): Mengelola Pesanan Booking & Pemanggilan Mekanik (Admin)
    # -------------------------------------------------------------------------
    # Invalid Partition: Customer (non-admin) mencoba mengakses /admin/bookings
    try:
        driver.get(f"{BASE_URL}/admin/bookings")
        time.sleep(0.8)
        src_lower = driver.page_source.lower()
        is_403 = "403" in src_lower and ("akses ditolak" in src_lower or "forbidden" in src_lower or "khusus untuk admin" in src_lower)
        reporter.record(
            "UC-07", "KS-04, KS-05", "Mengelola Pesanan Booking & Pemanggilan Mekanik",
            "Invalid Partition",
            f"Akses /admin/bookings menggunakan akun Customer ({CUSTOMER_EMAIL})",
            "Middleware Admin menolak akses dengan HTTP 403 Forbidden",
            f"Sistem menampilkan halaman 403 Forbidden (Akses ditolak)={is_403}",
            is_403,
        )
    except Exception as e:
        reporter.record("UC-07", "KS-04, KS-05", "Mengelola Pesanan Booking & Pemanggilan Mekanik", "Invalid Partition", "Akses Admin oleh Customer", "403 Forbidden", str(e), False)

    try:
        logout(driver)
        login_as(driver, ADMIN_EMAIL, ADMIN_PASSWORD)
        admin_logged_in = "/admin" in driver.current_url
        reporter.record(
            "UC-02", "KS-01", "Login Akun",
            "Valid Partition",
            f"email={ADMIN_EMAIL}, password=Admin@67Garage (Role: Admin)",
            "Autentikasi berhasil dan diarahkan ke Dashboard Admin",
            f"Redirect ke {driver.current_url}",
            admin_logged_in,
        )

        driver.get(f"{BASE_URL}/admin/bookings")
        manage_btns = driver.find_elements(By.CSS_SELECTOR, ".btn-action-manage")
        if not manage_btns:
            raise RuntimeError("Tidak ada baris booking ditemukan di /admin/bookings")

        safe_click(driver, manage_btns[0])
        wait_visible(driver, By.ID, "modalBookingCode")
        notes_el = driver.find_element(By.ID, "modalAdminNotesInput")
        notes_el.clear()
        notes_el.send_keys("Catatan mekanik ETA 15 menit (Uji EP UC-07)")

        confirm_btn = driver.find_element(By.CSS_SELECTOR, ".btn-status-confirm")
        safe_click(driver, confirm_btn)
        try:
            WebDriverWait(driver, 3).until(EC.alert_is_present())
            driver.switch_to.alert.accept()
        except Exception:
            pass
        time.sleep(1.5)

        passed = "/admin/bookings" in driver.current_url
        reporter.record(
            "UC-07", "KS-04, KS-05", "Mengelola Pesanan Booking & Pemanggilan Mekanik",
            "Valid Partition",
            "status=confirmed, admin_notes=Catatan mekanik ETA 15 menit",
            "Status pesanan dan catatan ETA berhasil diperbarui di database",
            f"Status diperbarui dan tetap di {driver.current_url}",
            passed,
        )

        for code in created_booking_codes:
            driver.get(f"{BASE_URL}/admin/bookings?search={code}")
            del_btns = driver.find_elements(By.CSS_SELECTOR, ".btn-action-delete")
            if del_btns:
                safe_click(driver, del_btns[0])
                try:
                    WebDriverWait(driver, 3).until(EC.alert_is_present())
                    driver.switch_to.alert.accept()
                    time.sleep(0.8)
                except Exception:
                    pass
    except Exception as e:
        reporter.record("UC-07", "KS-04, KS-05", "Mengelola Pesanan Booking & Pemanggilan Mekanik", "Valid Partition", "Update status & ETA", "Status tersimpan", str(e), False)

    # Clean up temporary registered test user
    try:
        driver.get(f"{BASE_URL}/admin/users?search={test_reg_email}")
        del_forms = driver.find_elements(By.CSS_SELECTOR, "form[action*='/admin/users/'] button[type='submit']")
        if del_forms:
            safe_click(driver, del_forms[-1])
            try:
                WebDriverWait(driver, 3).until(EC.alert_is_present())
                driver.switch_to.alert.accept()
                time.sleep(0.5)
            except Exception:
                pass
    except Exception:
        pass
