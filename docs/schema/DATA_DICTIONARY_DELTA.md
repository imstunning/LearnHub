# Data dictionary delta (Step 05)

22 tabel tetap; 250 kolom (245 + 5), 41 FK. File `schema.json` memuat kamus penuh termasuk delta. `ERD_INITIALIZATION.mmd` memuat model setelah delta. Dokumen sumber tidak diubah.

| Tabel | Kolom baru | Tipe | Aturan |
|---|---|---|---|
| questions | visual_mode | ENUM(text,image,image_label) | Mode pilihan jawaban; required |
| questions | prompt_asset_id | BIGINT UNSIGNED | Ilustrasi prompt; nullable |
| questions | prompt_alt_text | VARCHAR(500) | Alt sesuai konteks pertanyaan; nullable |
| question_options | asset_id | BIGINT UNSIGNED | Aset opsi; nullable |
| question_options | asset_alt_text | VARCHAR(500) | Nama aksesibel opsi; nullable |

`assets.storage_key` = path relatif document root untuk aset bawaan (`assets/...`); upload materi/submission menggunakan private key terpisah. Snapshot quiz mendatang wajib menyimpan mode, prompt, alt dan opsi bersama urutan, ID/kunci internal. Jangan kirim key/explanation sebelum submit; akses publik hanya ilustrasi individual, bukan JSON.
