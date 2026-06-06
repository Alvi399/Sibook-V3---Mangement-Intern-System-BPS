import os
import subprocess
import sys
import time
import platform
import socket

def check_port(port, host='127.0.0.1'):
    """Memeriksa apakah port sedang digunakan (misal cek apakah database MySQL berjalan di 3306)"""
    sock = socket.socket(socket.AF_INET, socket.SOCK_STREAM)
    result = sock.connect_ex((host, port))
    sock.close()
    return result == 0

def main():
    print("="*60)
    print("🚀 MEMULAI SIBOOK V3.0 LOKAL")
    print("="*60)
    
    # 1. Cek apakah ada di folder yang benar (public_html)
    if not os.path.exists('artisan') or not os.path.exists('package.json'):
        print("❌ Error: Script ini gagal. Pastikan file 'run_sibook.py' ada di dalam folder 'public_html/'.")
        print("Folder saat ini:", os.getcwd())
        input("Tekan Enter untuk keluar...")
        sys.exit(1)

    # 2. Cek apakah MySQL kemungkinan berjalan (biasanya di port 3306)
    print("\n🔍 Mengecek ketersediaan Database MySQL...")
    if check_port(3306):
        print("✅ Database MySQL (port 3306) terdeteksi berjalan.")
    else:
        print("⚠️  MySQL (port 3306) belum berjalan. Mencoba menyalakannya otomatis...")
        try:
            subprocess.run(["sudo", "systemctl", "start", "mysql"], check=True)
            time.sleep(2)  # Tunggu MySQL benar-benar siap
            if check_port(3306):
                print("✅ MySQL berhasil dinyalakan!")
            else:
                print("❌ MySQL gagal dinyalakan. Jalankan manual: sudo systemctl start mysql")
                sys.exit(1)
        except subprocess.CalledProcessError:
            print("❌ Gagal menjalankan MySQL. Coba jalankan manual: sudo systemctl start mysql")
            sys.exit(1)
        
    time.sleep(1)

    # --- PEMILIHAN DATABASE ---
    print("\n" + "="*60)
    print("📂 PILIH SUMBER DATABASE:")
    print("="*60)
    print("  [1] Gunakan database dari .env (remote/production)")
    print("  [2] Gunakan database lokal (sibook_lokal)")
    print("="*60)
    
    db_choice = input("Pilihan Anda (1/2) [default: 1]: ").strip()
    if db_choice not in ('1', '2'):
        db_choice = '1'

    local_env = os.environ.copy()
    is_windows = platform.system() == "Windows"

    if db_choice == '2':
        # --- KONFIGURASI DATABASE LOKAL (TANPA MENGUBAH .ENV ASLI) ---
        print("\n🔧 Menggunakan database LOKAL (sibook_lokal)...")
        local_env["DB_CONNECTION"] = "mysql"
        local_env["DB_HOST"] = "127.0.0.1"
        local_env["DB_PORT"] = "3306"
        local_env["DB_DATABASE"] = "sibook_lokal"
        local_env["DB_USERNAME"] = "sibook_user"
        local_env["DB_PASSWORD"] = "SibookLocal123!"
    else:
        print("\n🌐 Menggunakan database dari .env (tidak ada override)...")
        # Inject UserSeeder saja ke database .env (tanpa dummy data)
        try:
            print("⏳ Memastikan akun admin tersedia (UserSeeder)...")
            if is_windows:
                subprocess.run("php artisan db:seed --class=UserSeeder --force", shell=True, env=local_env, check=True)
            else:
                subprocess.run(["php", "artisan", "db:seed", "--class=UserSeeder", "--force"], env=local_env, check=True)
            print("✅ Akun admin sudah tersedia.")
        except subprocess.CalledProcessError:
            print("⚠️  UserSeeder gagal atau sudah pernah dijalankan (dapat diabaikan).")
    # -------------------------------------------------------------


    # Lakukan pengecekan dan migrasi (hanya untuk database lokal)
    if db_choice == '2':
        try:
            print("\n⏳ Mengecek dan menjalankan Migrasi Database Lokal (jika ada)...")
            if is_windows:
                subprocess.run("php artisan migrate --force", shell=True, env=local_env, check=True)
            else:
                subprocess.run(["php", "artisan", "migrate", "--force"], env=local_env, check=True)
            print("✅ Migrasi selesai/terkini.")
            # Jalankan seeder otomatis setelah migrasi (aman dijalankan berulang kali)
            try:
                print("⏳ Mengisi data awal (seeder)...")
                if is_windows:
                    subprocess.run("php artisan db:seed --force", shell=True, env=local_env, check=True)
                else:
                    subprocess.run(["php", "artisan", "db:seed", "--force"], env=local_env, check=True)
                print("✅ Seeder selesai. Akun default sudah tersedia.")
            except subprocess.CalledProcessError:
                print("⚠️  Seeder sudah pernah dijalankan atau terjadi error (dapat diabaikan).")
        except subprocess.CalledProcessError:
            print("⚠️ Perhatian: Gagal melakukan migrasi. Pastikan database 'sibook_lokal' sudah dibuat di MySQL.")
        # Lanjut saja karena mungkin database sudah ada isinya atau error lain yang tidak menghentikan serve
    
    print("\n🔄 Menjalankan Server...")

    # Menjalankan PHP Artisan Server (Backend) dengan Database Lokal
    print("⏳ Menjalankan PHP Laravel Backend...")
    try:
        if is_windows:
            backend_cmd = "php artisan serve"
            backend_process = subprocess.Popen(backend_cmd, shell=True, env=local_env)
        else:
            backend_cmd = ["php", "artisan", "serve"]
            # Pakai preexec_fn agar saat parent mati, child ikut mati (khusus Linux/Mac)
            backend_process = subprocess.Popen(backend_cmd, preexec_fn=os.setsid, env=local_env) 
            
    except Exception as e:
        print(f"❌ Gagal menjalankan Backend PHP: {e}")
        sys.exit(1)

    # Menjalankan Vite Server (Frontend)
    print("⏳ Menjalankan Vite Frontend...")
    time.sleep(1) # Beri jeda 1 detik
    try:
        if is_windows:
            frontend_cmd = "npm run dev"
            frontend_process = subprocess.Popen(frontend_cmd, shell=True)
        else:
            frontend_cmd = ["npm", "run", "dev"]
            frontend_process = subprocess.Popen(frontend_cmd, preexec_fn=os.setsid)
            
    except Exception as e:
        print(f"❌ Gagal menjalankan Frontend Vite: {e}")
        if not is_windows:
            os.killpg(os.getpgid(backend_process.pid), 9)
        else:
            backend_process.terminate()
        sys.exit(1)

    print("\n" + "="*60)
    print("✅ SEMUA SERVICE BERHASIL DIJALANKAN LENGKAP!")
    print("🌐 Buka Web Browser Anda ke: http://127.0.0.1:8000")
    print("🛑 Tekan 'Ctrl + C' di terminal ini untuk MENGHENTIKAN server.")
    print("="*60 + "\n")

    try:
        # Menjaga script Python tetap berjalan (monitoring)
        while True:
            time.sleep(1)
            
            # Jika salah satu mati tak normal, beri info
            if backend_process.poll() is not None:
                print("\n⚠️  PHP Artisan Backend telah berhenti.")
                break
            if frontend_process.poll() is not None:
                print("\n⚠️  Vite Frontend telah berhenti.")
                break
                
    except KeyboardInterrupt:
        print("\n\n🛑 Menerima perintah berhenti (Ctrl+C)...")
    
    finally:
        # Pukul rata untuk mematikan semua process (termasuk child dari shell=True/setsid)
        print("Mematikan semua service...")
        import signal
        if is_windows:
            subprocess.call(['taskkill', '/F', '/T', '/PID', str(backend_process.pid)], stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
            subprocess.call(['taskkill', '/F', '/T', '/PID', str(frontend_process.pid)], stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
        else:
            try: os.killpg(os.getpgid(backend_process.pid), signal.SIGTERM)
            except: pass
            try: os.killpg(os.getpgid(frontend_process.pid), signal.SIGTERM)
            except: pass
            
        print("✔️  Service berhasil dihentikan. Sampai jumpa!")

if __name__ == '__main__':
    main()
