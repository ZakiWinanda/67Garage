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
    ensure_invalid_txt_file,
    ensure_test_image,
    login_as,
    logout,
    safe_click,
    wait_visible,
)


def run_iterasi_2(driver, reporter: BlackBoxReporter):
    print("\n=== PENGUJIAN BLACK BOX (EQUIVALENCE PARTITIONING): ITERASI KEDUA (UC-08 s/d UC-16) ===")
    unique_ts = str(int(time.time()))
    test_img = ensure_test_image()
    invalid_txt = ensure_invalid_txt_file()

    # -------------------------------------------------------------------------
    # UC-08 (KP-09): Melihat Riwayat & Tiket Booking (Customer)
    # -------------------------------------------------------------------------
    # Invalid Partition: Mengakses /profil tanpa login (Guest)
    try:
        logout(driver)
        driver.get(f"{BASE_URL}/profil")
        time.sleep(0.8)
        redirected_to_login = "/login" in driver.current_url
        reporter.record(
            "UC-08", "KP-09", "Melihat Riwayat & Tiket Booking",
            "Invalid Partition",
            "Akses langsung rute /profil tanpa login (Guest)",
            "Middleware auth menolak akses dan mengalihkan ke halaman /login",
            f"Dialihkan ke {driver.current_url}",
            redirected_to_login,
        )
    except Exception as e:
        reporter.record("UC-08", "KP-09", "Melihat Riwayat & Tiket Booking", "Invalid Partition", "Akses /profil tanpa login", "Dialihkan ke /login", str(e), False)

    # Valid Partition: Login sebagai Customer lalu buka /profil dan detail tiket
    try:
        login_as(driver, CUSTOMER_EMAIL, CUSTOMER_PASSWORD)
        driver.get(f"{BASE_URL}/profil")
        riwayat_el = wait_visible(driver, By.ID, "riwayat")
        ticket_links = driver.find_elements(By.CSS_SELECTOR, "#riwayat a[href*='/booking/']")
        ticket_opened = False
        if ticket_links:
            detail_links = [
                el for el in ticket_links
                if "/booking/" in (el.get_attribute("href") or "") and not el.get_attribute("href").endswith("/booking")
            ]
            if detail_links:
                safe_click(driver, detail_links[0])
                WebDriverWait(driver, 10).until(lambda d: "/booking/" in d.current_url)
                ticket_opened = True
        reporter.record(
            "UC-08", "KP-09", "Melihat Riwayat & Tiket Booking",
            "Valid Partition",
            "Akses /profil sebagai Customer terautentikasi dan klik Buka Tiket Servis",
            "Menampilkan daftar riwayat reservasi dan detail tiket beserta status terkini",
            f"Panel #riwayat tampil, detail tiket dibuka={ticket_opened} ({driver.current_url})",
            riwayat_el is not None and ticket_opened,
        )
    except Exception as e:
        reporter.record("UC-08", "KP-09", "Melihat Riwayat & Tiket Booking", "Valid Partition", "Lihat riwayat & tiket", "Detail tiket tampil", str(e), False)

    # -------------------------------------------------------------------------
    # UC-14 (KP-11): Menggunakan Voucher (Customer)
    # -------------------------------------------------------------------------
    try:
        driver.get(f"{BASE_URL}/booking")
        svc_radios = driver.find_elements(By.CSS_SELECTOR, "input[name='service_id']")
        if svc_radios:
            safe_click(driver, svc_radios[0])
        time.sleep(0.3)

        # Invalid Partition: Kode voucher tidak terdaftar
        voucher_input = wait_visible(driver, By.ID, "voucher_code")
        voucher_input.clear()
        voucher_input.send_keys("KODETIDAKVALID999")
        apply_btn = driver.find_element(By.ID, "btnApplyVoucher")
        safe_click(driver, apply_btn)
        WebDriverWait(driver, 15).until(
            lambda d: d.find_element(By.ID, "btnApplyVoucher").is_enabled()
            and d.find_element(By.ID, "voucherMessage").is_displayed()
            and len(d.find_element(By.ID, "voucherMessage").text.strip()) > 0
        )
        msg_el = driver.find_element(By.ID, "voucherMessage")
        prev_msg = msg_el.text.strip()
        invalid_handled = msg_el.is_displayed() and len(prev_msg) > 0
        reporter.record(
            "UC-14", "KP-11", "Menggunakan Voucher",
            "Invalid Partition",
            "voucher_code=KODETIDAKVALID999 (tidak terdaftar)",
            "Sistem menampilkan pesan error dan mempertahankan harga normal layanan",
            f"Pesan voucher: '{prev_msg}'",
            invalid_handled,
        )

        # Valid Partition: Kode voucher valid (HEMAT20)
        voucher_input = driver.find_element(By.ID, "voucher_code")
        voucher_input.clear()
        voucher_input.send_keys("HEMAT20")
        safe_click(driver, driver.find_element(By.ID, "btnApplyVoucher"))
        WebDriverWait(driver, 15).until(
            lambda d: d.find_element(By.ID, "btnApplyVoucher").is_enabled()
            and d.find_element(By.ID, "voucherMessage").text.strip() != prev_msg
        )
        msg_el = driver.find_element(By.ID, "voucherMessage")
        msg_text = msg_el.text.strip()
        valid_applied = msg_el.is_displayed() and ("berhasil" in msg_text.lower() or "hemat" in msg_text.lower())
        reporter.record(
            "UC-14", "KP-11", "Menggunakan Voucher",
            "Valid Partition",
            "voucher_code=HEMAT20 (aktif & memenuhi syarat)",
            "Sistem menghitung potongan harga dan memperbarui rincian total tagihan",
            f"Pesan voucher: '{msg_text}'; Total: {driver.find_element(By.ID, 'summaryTotal').text}",
            valid_applied,
        )
    except Exception as e:
        reporter.record("UC-14", "KP-11", "Menggunakan Voucher", "Valid/Invalid Partition", "Uji voucher", "Validasi voucher berjalan", str(e), False)

    # Login as Admin for Admin Use Cases
    logout(driver)
    login_as(driver, ADMIN_EMAIL, ADMIN_PASSWORD)

    # -------------------------------------------------------------------------
    # UC-09 (KS-02): Kelola Galeri Pit & Showoff (Admin)
    # -------------------------------------------------------------------------
    try:
        # Invalid Partition: Unggah berkas non-gambar (.txt)
        driver.get(f"{BASE_URL}/admin/gallery")
        file_input = driver.find_element(By.ID, "galleryImageInput")
        driver.execute_script("arguments[0].style.display = 'block';", file_input)
        file_input.send_keys(invalid_txt)
        driver.find_element(By.ID, "galleryTitle").send_keys("Invalid File Test")
        safe_click(driver, driver.find_element(By.CSS_SELECTOR, "#adminGalleryUploadForm button[type='submit']"))
        time.sleep(1)
        rejected = "Invalid File Test" not in driver.page_source or "error" in driver.page_source.lower() or "gambar" in driver.page_source.lower()
        reporter.record(
            "UC-09", "KS-02", "Kelola Galeri Pit & Showoff",
            "Invalid Partition",
            "image=invalid_file.txt (format bukan JPG/PNG/WEBP)",
            "Sistem menolak unggahan dan menampilkan pesan kesalahan validasi berkas",
            f"Berkas .txt ditolak validasi={rejected}",
            rejected,
        )

        # Valid Partition: Unggah gambar PNG valid
        driver.get(f"{BASE_URL}/admin/gallery")
        gallery_title = f"Uji Selenium Galeri {unique_ts}"
        file_input = driver.find_element(By.ID, "galleryImageInput")
        driver.execute_script("arguments[0].style.display = 'block';", file_input)
        file_input.send_keys(test_img)
        driver.find_element(By.ID, "galleryTitle").send_keys(gallery_title)
        Select(driver.find_element(By.ID, "galleryCategory")).select_by_index(0)
        driver.find_element(By.ID, "galleryDescription").send_keys("Foto uji Equivalence Partitioning Valid")
        safe_click(driver, driver.find_element(By.CSS_SELECTOR, "#adminGalleryUploadForm button[type='submit']"))
        time.sleep(1.2)

        uploaded = gallery_title in driver.page_source
        if uploaded:
            del_btns = driver.find_elements(By.CSS_SELECTOR, "form[action*='/admin/gallery/'] button[type='submit']")
            if del_btns:
                safe_click(driver, del_btns[0])
                try:
                    WebDriverWait(driver, 3).until(EC.alert_is_present())
                    driver.switch_to.alert.accept()
                    time.sleep(0.8)
                except Exception:
                    pass

        reporter.record(
            "UC-09", "KS-02", "Kelola Galeri Pit & Showoff",
            "Valid Partition",
            f"image=test_image.png (valid), title={gallery_title}",
            "Foto berhasil divalidasi, tersimpan di database, dan tampil di daftar foto aktif",
            f"Foto '{gallery_title}' tampil di daftar={uploaded}",
            uploaded,
        )
    except Exception as e:
        reporter.record("UC-09", "KS-02", "Kelola Galeri Pit & Showoff", "Valid Partition", "Unggah & hapus galeri", "Galeri terupdate", str(e), False)

    # -------------------------------------------------------------------------
    # UC-10 (KS-03): Kelola Banner Slider Beranda (Admin)
    # -------------------------------------------------------------------------
    try:
        # Invalid Partition: Berkas bukan gambar (.txt)
        driver.get(f"{BASE_URL}/admin/banners")
        driver.find_element(By.CSS_SELECTOR, "#uploadCard input[name='title']").send_keys("Invalid Banner TXT")
        driver.find_element(By.CSS_SELECTOR, "#uploadCard input[name='image']").send_keys(invalid_txt)
        safe_click(driver, driver.find_element(By.CSS_SELECTOR, "#uploadCard button[type='submit']"))
        time.sleep(1)
        rejected_b = "Invalid Banner TXT" not in driver.page_source or "gambar" in driver.page_source.lower()
        reporter.record(
            "UC-10", "KS-03", "Kelola Banner Slider Beranda",
            "Invalid Partition",
            "image=invalid_file.txt (bukan file gambar)",
            "Sistem menolak berkas non-gambar dan mempertahankan daftar banner",
            f"Berkas .txt ditolak validasi={rejected_b}",
            rejected_b,
        )

        # Valid Partition: Unggah gambar PNG valid
        driver.get(f"{BASE_URL}/admin/banners")
        banner_title = f"Banner Selenium {unique_ts}"
        driver.find_element(By.CSS_SELECTOR, "#uploadCard input[name='title']").send_keys(banner_title)
        driver.find_element(By.CSS_SELECTOR, "#uploadCard input[name='image']").send_keys(test_img)
        safe_click(driver, driver.find_element(By.CSS_SELECTOR, "#uploadCard button[type='submit']"))
        time.sleep(1.2)

        uploaded = banner_title in driver.page_source
        if uploaded:
            del_btns = driver.find_elements(By.CSS_SELECTOR, "form[action*='/admin/banners/'][method='POST'] button[title='Hapus Banner']")
            if del_btns:
                safe_click(driver, del_btns[-1])
                try:
                    WebDriverWait(driver, 3).until(EC.alert_is_present())
                    driver.switch_to.alert.accept()
                    time.sleep(0.8)
                except Exception:
                    pass

        reporter.record(
            "UC-10", "KS-03", "Kelola Banner Slider Beranda",
            "Valid Partition",
            f"image=test_image.png, title={banner_title}",
            "Banner slider berhasil disimpan ke database dan tampil di daftar banner",
            f"Banner '{banner_title}' tampil di daftar={uploaded}",
            uploaded,
        )
    except Exception as e:
        reporter.record("UC-10", "KS-03", "Kelola Banner Slider Beranda", "Valid Partition", "Unggah banner slider", "Banner terupdate", str(e), False)

    # -------------------------------------------------------------------------
    # UC-11 (KS-10): Kelola Foto Kapabilitas Servis (Admin)
    # -------------------------------------------------------------------------
    try:
        driver.get(f"{BASE_URL}/admin/capabilities")
        wait_visible(driver, By.ID, "formCap_1")

        # Invalid Partition: Submit form dengan berkas non-gambar (.txt)
        driver.find_element(By.ID, "fileInput_1").send_keys(invalid_txt)
        safe_click(driver, driver.find_element(By.ID, "btnSubmit_1"))
        time.sleep(1)
        rejected_cap = "/admin/capabilities" in driver.current_url and "berhasil" not in driver.page_source.lower()
        reporter.record(
            "UC-11", "KS-10", "Kelola Foto Kapabilitas Servis",
            "Invalid Partition",
            "Sheet 01 image=invalid_file.txt (format bukan gambar)",
            "Sistem menolak unggahan dan menampilkan pesan kesalahan validasi berkas",
            f"Tetap di {driver.current_url}, unggahan ditolak={rejected_cap}",
            rejected_cap,
        )

        # Valid Partition: Unggah test_image.png pada Sheet 01, klik Simpan Foto, lalu verifikasi tersimpan
        driver.get(f"{BASE_URL}/admin/capabilities")
        wait_visible(driver, By.ID, "fileInput_1").send_keys(test_img)
        safe_click(driver, driver.find_element(By.ID, "btnSubmit_1"))
        time.sleep(1.2)
        cap_saved = "berhasil" in driver.page_source.lower() or len(driver.find_elements(By.CSS_SELECTOR, "form[action*='/admin/capabilities/1/reset']")) > 0

        # Kembalikan ke foto default agar data uji tetap bersih
        reset_btns = driver.find_elements(By.CSS_SELECTOR, "form[action*='/admin/capabilities/1/reset'] button[type='submit']")
        if reset_btns:
            safe_click(driver, reset_btns[0])
            try:
                WebDriverWait(driver, 3).until(EC.alert_is_present())
                driver.switch_to.alert.accept()
                time.sleep(0.8)
            except Exception:
                pass

        reporter.record(
            "UC-11", "KS-10", "Kelola Foto Kapabilitas Servis",
            "Valid Partition",
            "Sheet 01 image=test_image.png (format PNG valid), klik Simpan Foto",
            "Foto kapabilitas Sheet 01 berhasil diperbarui di database dan tombol reset aktif",
            f"Foto kapabilitas Sheet 01 tersimpan={cap_saved}",
            cap_saved,
        )
    except Exception as e:
        reporter.record("UC-11", "KS-10", "Kelola Foto Kapabilitas Servis", "Valid Partition", "Unggah foto kapabilitas", "Foto tersimpan", str(e), False)

    # -------------------------------------------------------------------------
    # UC-12 (KS-06): Mengelola Data Pengguna (Admin)
    # -------------------------------------------------------------------------
    try:
        # Invalid Partition: Email duplikat sudah terdaftar
        driver.get(f"{BASE_URL}/admin/users/create")
        wait_visible(driver, By.ID, "name").send_keys("Duplikat User Admin")
        driver.find_element(By.ID, "email").send_keys(CUSTOMER_EMAIL)
        Select(driver.find_element(By.ID, "role")).select_by_value("user")
        driver.find_element(By.ID, "password").send_keys("Password123!")
        driver.find_element(By.ID, "password_confirmation").send_keys("Password123!")
        safe_click(driver, driver.find_element(By.ID, "btnSubmitUser"))
        time.sleep(1)
        rejected_u = "/admin/users/create" in driver.current_url
        reporter.record(
            "UC-12", "KS-06", "Mengelola Data Pengguna",
            "Invalid Partition",
            f"email={CUSTOMER_EMAIL} (sudah terdaftar di database)",
            "Sistem menolak penambahan user dan menampilkan pesan error email sudah terdaftar",
            f"Tetap di /admin/users/create ({driver.current_url})",
            rejected_u,
        )

        # Valid Partition: Tambah user baru
        driver.get(f"{BASE_URL}/admin/users/create")
        new_user_email = f"adm_user_{unique_ts}@67garage.id"
        wait_visible(driver, By.ID, "name").send_keys(f"User Test {unique_ts}")
        driver.find_element(By.ID, "email").send_keys(new_user_email)
        driver.find_element(By.ID, "phone").send_keys("081211112222")
        Select(driver.find_element(By.ID, "role")).select_by_value("user")
        driver.find_element(By.ID, "password").send_keys("Password123!")
        driver.find_element(By.ID, "password_confirmation").send_keys("Password123!")
        safe_click(driver, driver.find_element(By.ID, "btnSubmitUser"))
        WebDriverWait(driver, 10).until(lambda d: "/admin/users" in d.current_url and "/create" not in d.current_url)

        driver.get(f"{BASE_URL}/admin/users?search={new_user_email}")
        found = new_user_email in driver.page_source
        if found:
            del_btns = driver.find_elements(By.CSS_SELECTOR, "form[action*='/admin/users/'] button[type='submit']")
            if del_btns:
                safe_click(driver, del_btns[0])
                try:
                    WebDriverWait(driver, 3).until(EC.alert_is_present())
                    driver.switch_to.alert.accept()
                    time.sleep(0.6)
                except Exception:
                    pass

        reporter.record(
            "UC-12", "KS-06", "Mengelola Data Pengguna",
            "Valid Partition",
            f"nama=User Test, email={new_user_email}, role=user, password=Password123!",
            "Data pengguna berhasil ditambahkan ke database dan tampil pada tabel akun pengguna",
            f"Pengguna '{new_user_email}' ditemukan di tabel={found}",
            found,
        )
    except Exception as e:
        reporter.record("UC-12", "KS-06", "Mengelola Data Pengguna", "Valid Partition", "CRUD pengguna", "Pengguna tersimpan", str(e), False)

    # -------------------------------------------------------------------------
    # UC-13 (KS-07): Mengelola Data Inventaris (Admin)
    # -------------------------------------------------------------------------
    try:
        # Invalid Partition: Harga negatif (-5000) / input tidak valid
        driver.get(f"{BASE_URL}/admin/products")
        driver.execute_script("openAddProductModal();")
        wait_visible(driver, By.ID, "prodName").send_keys("Produk Invalid Negatif")
        driver.find_element(By.ID, "prodPrice").send_keys("-5000")
        safe_click(driver, driver.find_element(By.CSS_SELECTOR, "#productModalForm button[type='submit']"))
        time.sleep(0.8)
        rejected_prod = "Produk Invalid Negatif" not in driver.page_source or driver.find_element(By.ID, "productModalOverlay").is_displayed()
        reporter.record(
            "UC-13", "KS-07", "Mengelola Data Inventaris",
            "Invalid Partition",
            "name=Produk Invalid Negatif, price=-5000 (< 0)",
            "Sistem menolak penyimpanan karena harga bernilai negatif (min=0)",
            f"Penyimpanan ditolak validasi={rejected_prod}",
            rejected_prod,
        )

        # Valid Partition: Tambah produk inventaris valid
        driver.get(f"{BASE_URL}/admin/products")
        prod_name = f"Busi Test Selenium {unique_ts}"
        prod_sku = f"TST-{unique_ts[-5:]}"
        driver.execute_script("openAddProductModal();")
        wait_visible(driver, By.ID, "prodName").send_keys(prod_name)
        driver.find_element(By.ID, "prodSku").send_keys(prod_sku)
        driver.find_element(By.ID, "prodCategory").send_keys("Pengapian")
        driver.find_element(By.ID, "prodPrice").send_keys("95000")
        stock_el = driver.find_element(By.ID, "prodStock")
        stock_el.clear()
        stock_el.send_keys("15")
        safe_click(driver, driver.find_element(By.CSS_SELECTOR, "#productModalForm button[type='submit']"))
        time.sleep(1.2)

        driver.get(f"{BASE_URL}/admin/products?tab=katalog&search={prod_sku}")
        found_prod = prod_name in driver.page_source
        driver.get(f"{BASE_URL}/admin/products?tab=omset")
        omset_ok = "OMSET" in driver.page_source.upper()

        if found_prod:
            driver.get(f"{BASE_URL}/admin/products?tab=katalog&search={prod_sku}")
            del_btns = driver.find_elements(By.CSS_SELECTOR, "form[action*='/admin/products/'] button[type='submit']")
            del_forms = [b for b in del_btns if "trash" in b.get_attribute("innerHTML").lower() or b.get_attribute("title") == "Hapus Produk"]
            if del_forms:
                safe_click(driver, del_forms[-1])
                try:
                    WebDriverWait(driver, 3).until(EC.alert_is_present())
                    driver.switch_to.alert.accept()
                    time.sleep(0.6)
                except Exception:
                    pass

        reporter.record(
            "UC-13", "KS-07", "Mengelola Data Inventaris",
            "Valid Partition",
            f"name={prod_name}, sku={prod_sku}, price=95000, stock=15",
            "Produk baru tersimpan di database, tampil di katalog, dan tab Omset dapat diakses",
            f"Produk '{prod_name}' tampil={found_prod}, Tab Omset tampil={omset_ok}",
            found_prod and omset_ok,
        )
    except Exception as e:
        reporter.record("UC-13", "KS-07", "Mengelola Data Inventaris", "Valid Partition", "CRUD inventaris", "Produk tersimpan", str(e), False)

    # -------------------------------------------------------------------------
    # UC-15 (KS-09): Kelola Voucher Diskon (Admin)
    # -------------------------------------------------------------------------
    try:
        # Invalid Partition: Kode duplikat (HEMAT20) / nilai diskon 0
        driver.get(f"{BASE_URL}/admin/vouchers")
        wait_visible(driver, By.ID, "code").send_keys("HEMAT20")
        driver.find_element(By.ID, "title").send_keys("Duplikat Voucher")
        Select(driver.find_element(By.ID, "discount_type")).select_by_value("fixed")
        driver.find_element(By.ID, "discount_value").send_keys("0")
        safe_click(driver, driver.find_element(By.CSS_SELECTOR, "#createVoucherForm button[type='submit']"))
        time.sleep(0.8)
        rejected_v = "Duplikat Voucher" not in driver.page_source
        reporter.record(
            "UC-15", "KS-09", "Kelola Voucher Diskon",
            "Invalid Partition",
            "code=HEMAT20 (duplikat), discount_value=0 (< 1)",
            "Sistem menolak penerbitan voucher duplikat atau bernilai 0",
            f"Penerbitan voucher tidak valid ditolak={rejected_v}",
            rejected_v,
        )

        # Valid Partition: Terbitkan voucher baru
        driver.get(f"{BASE_URL}/admin/vouchers")
        v_code = f"SEL{unique_ts[-5:]}"
        wait_visible(driver, By.ID, "code").send_keys(v_code)
        driver.find_element(By.ID, "title").send_keys(f"Promo Selenium {unique_ts}")
        Select(driver.find_element(By.ID, "discount_type")).select_by_value("fixed")
        driver.find_element(By.ID, "discount_value").send_keys("25000")
        valid_until = (datetime.now() + timedelta(days=30)).strftime("%Y-%m-%d")
        driver.find_element(By.ID, "valid_until").send_keys(valid_until)
        safe_click(driver, driver.find_element(By.CSS_SELECTOR, "#createVoucherForm button[type='submit']"))
        time.sleep(1.2)

        driver.get(f"{BASE_URL}/admin/vouchers?search={v_code}")
        found_v = v_code in driver.page_source
        if found_v:
            del_btns = driver.find_elements(By.CSS_SELECTOR, "form[action*='/admin/vouchers/'] button[type='submit']")
            del_only = [b for b in del_btns if "hapus" in b.text.lower() or "trash" in b.get_attribute("innerHTML").lower()]
            if del_only:
                safe_click(driver, del_only[0])
                try:
                    WebDriverWait(driver, 3).until(EC.alert_is_present())
                    driver.switch_to.alert.accept()
                    time.sleep(0.6)
                except Exception:
                    pass

        reporter.record(
            "UC-15", "KS-09", "Kelola Voucher Diskon",
            "Valid Partition",
            f"code={v_code}, discount_type=fixed, discount_value=25000",
            "Voucher tersimpan ke database dan tampil pada Daftar Voucher Promo",
            f"Voucher '{v_code}' tampil di daftar={found_v}",
            found_v,
        )
    except Exception as e:
        reporter.record("UC-15", "KS-09", "Kelola Voucher Diskon", "Valid Partition", "CRUD voucher", "Voucher tersimpan", str(e), False)

    # -------------------------------------------------------------------------
    # UC-16 (KS-08): Mengelola Banner Promo (Admin)
    # -------------------------------------------------------------------------
    try:
        # Invalid Partition: Pilih Format 2 (Banner/Poster) lalu unggah berkas non-gambar (.txt)
        driver.get(f"{BASE_URL}/admin/promo")
        wait_visible(driver, By.ID, "promoForm")
        safe_click(driver, driver.find_element(By.ID, "modeBannerBtn"))
        time.sleep(0.3)
        driver.find_element(By.ID, "banner_image").send_keys(invalid_txt)
        safe_click(driver, driver.find_element(By.CSS_SELECTOR, "#promoForm button[type='submit']"))
        time.sleep(1)
        rejected_promo = "/admin/promo" in driver.current_url and "berhasil" not in driver.page_source.lower()
        reporter.record(
            "UC-16", "KS-08", "Mengelola Banner Promo",
            "Invalid Partition",
            "display_mode=banner, banner_image=invalid_file.txt (bukan file gambar)",
            "Sistem menolak berkas non-gambar dan menampilkan pesan error validasi",
            f"Berkas .txt ditolak validasi={rejected_promo}",
            rejected_promo,
        )

        # Valid Partition: Pilih Format 1 (Teks) dengan judul 'Promo Servis Berkala 67 Garage'
        driver.get(f"{BASE_URL}/admin/promo")
        wait_visible(driver, By.ID, "promoForm")
        safe_click(driver, driver.find_element(By.ID, "modeTextBtn"))
        time.sleep(0.3)
        title_el = driver.find_element(By.ID, "title")
        test_promo_title = "Promo Servis Berkala 67 Garage"
        title_el.clear()
        title_el.send_keys(test_promo_title)
        safe_click(driver, driver.find_element(By.CSS_SELECTOR, "#promoForm button[type='submit']"))
        time.sleep(1)
        saved_ok = "/admin/promo" in driver.current_url and (
            "berhasil" in driver.page_source.lower()
            or driver.find_element(By.ID, "title").get_attribute("value") == test_promo_title
        )
        reporter.record(
            "UC-16", "KS-08", "Mengelola Banner Promo",
            "Valid Partition",
            f"display_mode=text, title='{test_promo_title}'",
            "Konfigurasi promo tersimpan ke tabel promos tanpa error",
            f"Simpan perubahan promo berhasil={saved_ok}",
            saved_ok,
        )
    except Exception as e:
        reporter.record("UC-16", "KS-08", "Mengelola Banner Promo", "Valid Partition", "Simpan promo", "Promo tersimpan", str(e), False)

    # -------------------------------------------------------------------------
    # UC-17 (KS-11): Kelola Paket Servis (Admin)
    # -------------------------------------------------------------------------
    try:
        # Invalid Partition: Harga negatif (-10000)
        driver.get(f"{BASE_URL}/admin/services")
        safe_click(driver, wait_visible(driver, By.CSS_SELECTOR, "button[onclick='openAddServiceModal()']"))
        wait_visible(driver, By.ID, "svcName").send_keys("Paket Invalid Negatif")
        driver.find_element(By.ID, "svcCategory").send_keys("Perawatan Rutin")
        dur_el = driver.find_element(By.ID, "svcDuration")
        dur_el.clear()
        dur_el.send_keys("60")
        driver.find_element(By.ID, "svcPrice").send_keys("-10000")
        safe_click(driver, driver.find_element(By.CSS_SELECTOR, "#serviceModalForm button[type='submit']"))
        time.sleep(1)
        rejected_svc = "Paket Invalid Negatif" not in driver.page_source
        reporter.record(
            "UC-17", "KS-11", "Kelola Paket Servis",
            "Invalid Partition",
            "name=Paket Invalid Negatif, price=-10000 (< 0)",
            "Sistem menolak penyimpanan karena harga bernilai negatif (min=0)",
            f"Penyimpanan paket tidak valid ditolak={rejected_svc}",
            rejected_svc,
        )

        # Valid Partition: Tambah paket servis baru yang valid lalu bersihkan
        driver.get(f"{BASE_URL}/admin/services")
        svc_name = f"Servis Uji Selenium {unique_ts}"
        safe_click(driver, wait_visible(driver, By.CSS_SELECTOR, "button[onclick='openAddServiceModal()']"))
        wait_visible(driver, By.ID, "svcName").send_keys(svc_name)
        driver.find_element(By.ID, "svcCategory").send_keys("Perawatan Rutin")
        dur_el = driver.find_element(By.ID, "svcDuration")
        dur_el.clear()
        dur_el.send_keys("45")
        driver.find_element(By.ID, "svcPrice").send_keys("175000")
        driver.find_element(By.ID, "svcDesc").send_keys("Uji Equivalence Partitioning paket servis")
        safe_click(driver, driver.find_element(By.CSS_SELECTOR, "#serviceModalForm button[type='submit']"))
        time.sleep(1.2)

        driver.get(f"{BASE_URL}/admin/services?search={svc_name}")
        found_svc = svc_name in driver.page_source
        if found_svc:
            del_btns = driver.find_elements(By.CSS_SELECTOR, "form[action*='/admin/services/'] button[title='Hapus']")
            if del_btns:
                safe_click(driver, del_btns[0])
                try:
                    WebDriverWait(driver, 3).until(EC.alert_is_present())
                    driver.switch_to.alert.accept()
                    time.sleep(0.6)
                except Exception:
                    pass

        reporter.record(
            "UC-17", "KS-11", "Kelola Paket Servis",
            "Valid Partition",
            f"name={svc_name}, category=Perawatan Rutin, price=175000, duration=45",
            "Paket servis tersimpan ke database dan tampil pada daftar paket servis",
            f"Paket servis '{svc_name}' tampil di tabel={found_svc}",
            found_svc,
        )
    except Exception as e:
        reporter.record("UC-17", "KS-11", "Kelola Paket Servis", "Valid/Invalid Partition", "CRUD paket servis", "Paket servis tersimpan", str(e), False)
