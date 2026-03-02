# 3SPORTAL – Eğitim Portalı

> **3S Grup Bilgisayar ve Bilişim Sistemleri** tarafından geliştirilen online eğitim platformu.  
> Laravel 10 + Tailwind CSS + Docker tabanlı, kapsamlı CRUD admin paneliyle birlikte gelir.

---

## 🚀 Özellikler

### Kullanıcı Tarafı
- 🎓 **Kurslar** – Kurs listesi, detay sayfası, ders takibi
- 📦 **Ürünler** – Ürün kataloğu
- 💼 **İş Fırsatları** – İlan listesi ve detayları
- 🎟️ **Destek Talepleri (Tickets)** – Ticket oluşturma & takip
- 👤 **Profil Yönetimi** – Kullanıcı bilgilerini düzenleme
- 🌙 **Dark Mode** – localStorage tabanlı karanlık/açık tema geçişi

### Admin Paneli (`/admin`)
- 📊 **Dashboard**
- 📚 **Kurs & Ders CRUD**
- 📦 **Ürün CRUD**
- 💼 **İş Fırsatı CRUD**
- 📢 **Duyuru CRUD**
- 🎟️ **Destek Talebi Yönetimi** (durum güncelleme)
- 👥 **Kullanıcı Yönetimi** (soft delete, rol atama, arama & filtre)

### Teknik Özellikler
- **Laravel 10** (PHP 8.2)
- **Laravel Breeze** (kimlik doğrulama)
- **Alpine.js** (dropdown/interaktif bileşenler)
- **Tailwind CSS v3** (`darkMode: 'class'`)
- **SQLite** veritabanı
- **Docker Compose** ile tek komutta kurulum

---

## 📋 Gereksinimler

| Araç | Sürüm |
|------|-------|
| Docker | 20+ |
| Docker Compose | v2+ |
| Git | herhangi |

> PHP, Node.js veya Composer'ı local olarak kurmanıza gerek yoktur — tüm işlemler Docker içinde çalışır.

---

## ⚡ Kurulum

```bash
# 1. Repoyu klonlayın
git clone https://github.com/alperensaricayir/eduportalan.git
cd eduportalan

# 2. Ortam dosyasını oluşturun
cp .env.example .env

# 3. Docker ile başlatın
docker compose up -d --build

# 4. Bağımlılıkları yükleyin ve veritabanını hazırlayın
docker exec egitimportalim_app composer install
docker exec egitimportalim_app php artisan key:generate
docker exec egitimportalim_app php artisan migrate --seed
docker exec egitimportalim_app npm run build

# 5. Tarayıcıda açın
# → http://localhost:8000
```

---

## 🔑 Varsayılan Kullanıcılar

| E-posta | Şifre | Rol |
|---------|-------|-----|
| `admin@egitimportalim.com` | `password` | Admin |
| `student@egitimportalim.com` | `password` | Üye |

---

## 🗂️ Proje Yapısı

```
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          # Admin CRUD controller'ları
│   │   └── ...             # Public controller'lar
│   ├── Models/             # Eloquent modelleri
│   └── Middleware/         # admin, admin_or_editor middleware
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── app.blade.php    # Ana site layout (dark mode toggle dahil)
│   │   │   └── admin.blade.php  # Admin panel layout
│   │   └── admin/               # Admin CRUD view'ları
│   └── css/app.css              # Tailwind + dark mode global overrides
├── routes/
│   └── web.php             # Tüm route tanımlamaları
├── docker-compose.yml
└── public/images/          # Statik logo dosyaları
```

---

## 🌙 Dark Mode

Dark mode sistemi `localStorage` tabanlı çalışır — sayfa yenilendiğinde tercih korunur.

- **Toggle butonu** tüm sayfalarda sağ üstte yer alır
- Sistem teması (`prefers-color-scheme`) otomatik algılanır
- CSS flash önlenmesi için init script `<head>` içindedir

---

## 🐳 Docker Servisleri

```yaml
services:
  app:   # PHP-FPM + Laravel (port 8000)
  nginx: # Web sunucu
```

Faydalı komutlar:

```bash
# Container'a bağlan
docker exec -it egitimportalim_app bash

# Cache temizle
docker exec egitimportalim_app php artisan cache:clear
docker exec egitimportalim_app php artisan view:clear

# CSS rebuild
docker exec egitimportalim_app npm run build
```

---

## 📸 Ekran Görüntüleri

| Ana Sayfa (Light) | Admin Panel |
|---|---|
| Kurs listesi, navbar, karanlık mod butonu | Dashboard, sidebar navigasyon |

---

## 🤝 Katkı

Pull request'ler açıktır. Büyük değişiklikler için önce bir issue açın.

---

## 📄 Lisans

Bu proje, **3S Grup Bilgisayar ve Bilişim Sistemleri** adına geliştirilmiştir.  
© 2026 3S Grup. Tüm hakları saklıdır.
