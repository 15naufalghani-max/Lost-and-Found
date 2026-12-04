# Lost and Found UPNVJ FIK
Final project for Web Programming — Information Systems, UPNVJ.
An application for tracking students lost item and gave back their lost item.
## Requirements
- PHP 8.3 or newer
- Composer
- MySQL (XAMPP)
## Running it from scratch
1. `git clone https://github.com/15naufalghani-max/Lost-and-Found.git`
2. `cd Lost-and-Found`
3. `composer install`
4. `npm install` lalu `npm run build`
5. `copy .env.example .env`
6. Buat database kosong `lostfound_fik` di phpMyAdmin
7. `php artisan key:generate`
8. `php artisan migrate:fresh --seed`
9. `php artisan storage:link`
10. `php artisan serve`, lalu buka http://127.0.0.1:8000
## Konfigurasi AI (opsional)
Fitur Smart Matching berjalan tanpa API key (memakai pencocokan kata kunci lokal). Untuk mengaktifkan AI:
1. Buat API key di Google AI Studio.
2. Isi `GEMINI_API_KEY` di file `.env` (jangan pernah di-commit).
3. Jalankan `php artisan config:clear`, lalu `php artisan ai:ping`. Hasil `OK: [...]` berarti AI aktif.
## Privasi dan Data
- NIM dan nama pengklaim hanya terlihat oleh pemilik barang yang diklaim.
- Foto bukti klaim disimpan privat (tidak dapat dibuka lewat URL publik) dan hanya dapat diunduh oleh pengklaim dan pemilik barang.
- Fitur Smart Matching mengirim judul, deskripsi, dan lokasi barang (email dan nomor telepon disamarkan terlebih dahulu) ke layanan AI Google Gemini. Pada free tier, Google dapat memakai data tersebut untuk meningkatkan produknya. Tanpa `GEMINI_API_KEY`, sistem memakai pencocokan kata kunci lokal dan tidak mengirim data ke luar.
## Division of work
| Name 				            | Student no. | Part built 				                     |
|-------------------------------|-------------|----------------------------------------------|
| Firyal Humaira Asyaffa 	    | 2510512082  | Frontend Developer (CRUD)                    |
| Kenzia Zahwa Eddyputri 	    | 2510512121  | UI/UX Designer & Frontend Lead 		         |
| Kenny Tana Haholongan Pandia  | 2510512027  | Backend Developer (System & Database) 	     |
| Muhammad Naufal Ghani 	    | 2510512072  | Backend Developer (Claim & Verification)     |
| Tracy Gabriella Donda Sitorus | 2510512122  | Frontend Developer (Search & Interaction)    |
| Vrista Darin Nadira	        | 2510512119  | Frontend Developer (User & Claim Management) |

