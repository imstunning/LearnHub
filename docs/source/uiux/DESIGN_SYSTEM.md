# LearnHub — Design System v1.1
**Draft untuk review | Step 04 | Revisi tipografi v1.1**

## Creative direction — Field Notes of Curiosity
Visual editorial petualangan: krem sebagai kanvas, tinta gelap, lavender, kuning mentega, hijau lembut; outline vektor membulat, komposisi asimetris dan peta pulau yang tidak wajib diikuti berurutan. Hindari estetika balita dan template CRUD generik. Referensi Quizlet, CodePolitan, Duolingo, Scratch/Code.org, Brilliant dan Knowt dipakai sebatas konsep aktivitas dan hierarki informasi, tidak menyalin aset maupun tata letak. Tidak dilakukan audit ulang situs eksternal pada tahap ini.

## Identitas
Logo: buku terbuka dan bintang kompas pada bentuk squircle; wordmark LearnHub. Gunakan horizontal di navbar/sidebar; icon pada favicon; mono untuk satu warna; dark untuk latar tinta. Minimum icon 24 px, wordmark 120 px; ruang bebas 1/4 lebar ikon; jangan stretch. File `assets/logo/`. Piko adalah kompas empat arah warna butter yellow, wajah bundar, aksen ungu, pipi lembut. Sepuluh pose konsisten; pose explain/wave berbagi siluet dan aksen, aksesori membedakan read/explore/think. Hindari emosi menyalahkan. Nama dan logo masih usulan. Character sheet `preview/identity.html`.

## Color tokens
| Token | Hex | Penggunaan |
|---|---|---|
| primary | `#7864DB` | Brand/dekorasi, bukan teks putih normal |
| primary-action | `#5943B6` | CTA dengan teks putih |
| secondary | `#E8DFFF` | Sesuai semantic token; kombinasi kontras di bawah |
| background | `#FAF8F1` | Sesuai semantic token; kombinasi kontras di bawah |
| surface | `#FFFFFF` | Sesuai semantic token; kombinasi kontras di bawah |
| text | `#26233E` | Sesuai semantic token; kombinasi kontras di bawah |
| muted | `#625D76` | Sesuai semantic token; kombinasi kontras di bawah |
| border | `#D9D2E8` | Sesuai semantic token; kombinasi kontras di bawah |
| success | `#25633D` | Sesuai semantic token; kombinasi kontras di bawah |
| success-bg | `#E4F3E7` | Sesuai semantic token; kombinasi kontras di bawah |
| warning | `#785008` | Sesuai semantic token; kombinasi kontras di bawah |
| warning-bg | `#FFF0C5` | Sesuai semantic token; kombinasi kontras di bawah |
| error | `#A12E42` | Sesuai semantic token; kombinasi kontras di bawah |
| error-bg | `#FCE6E9` | Sesuai semantic token; kombinasi kontras di bawah |
| info | `#27577E` | Sesuai semantic token; kombinasi kontras di bawah |
| focus | `#34217C` | Sesuai semantic token; kombinasi kontras di bawah |
| disabled | `#E7E3EC` | Sesuai semantic token; kombinasi kontras di bawah |
| hover | `#49349C` | Sesuai semantic token; kombinasi kontras di bawah |
| active | `#3F2C8C` | Sesuai semantic token; kombinasi kontras di bawah |
| coding | `#E8DFFF` | Sesuai semantic token; kombinasi kontras di bawah |
| english | `#FFDA79` | Sesuai semantic token; kombinasi kontras di bawah |
| science | `#CDEBC3` | Sesuai semantic token; kombinasi kontras di bawah |

Kontras dihitung dengan relative luminance sRGB (target teks normal 4.5:1). Primary #7864DB dipertahankan sebagai identitas, action #5943B6 sebagai tombol dengan teks putih.

| Foreground | Background | Ratio | Hasil |
|---|---|---:|---|
| text | background | 14.19:1 | Lulus 4.5 |
| text | surface | 15.08:1 | Lulus 4.5 |
| muted | surface | 6.27:1 | Lulus 4.5 |
| muted | background | 5.90:1 | Lulus 4.5 |
| surface | primary | 4.52:1 | Lulus 4.5 |
| surface | primary-action | 7.23:1 | Lulus 4.5 |
| text | coding | 11.80:1 | Lulus 4.5 |
| text | english | 11.17:1 | Lulus 4.5 |
| text | science | 11.68:1 | Lulus 4.5 |
| success | success-bg | 6.23:1 | Lulus 4.5 |
| warning | warning-bg | 6.28:1 | Lulus 4.5 |
| error | error-bg | 5.91:1 | Lulus 4.5 |
| info | surface | 7.63:1 | Lulus 4.5 |
| focus | surface | 12.69:1 | Lulus 4.5 |
| focus | background | 11.94:1 | Lulus 4.5 |

## Typography — revisi v1.1
Fredoka (500–600) untuk heading Explorer/public dan flashcard: bentuk membulat, ekspresif, tanpa terlihat seperti tulisan balita. Nunito (500 untuk body, 700–800 untuk label/CTA) untuk materi, form, navigasi, dan seluruh UI admin; admin heading 800 menjaga keterbacaan data. Arah ini menggantikan usulan Outfit/Plus Jakarta Sans dari v1.0 atas permintaan review font. Logo dan teks tertanam di ilustrasi SVG tidak diubah.

Preview HTML memuat Google Fonts saat internet tersedia; fallback heading Arial Rounded MT Bold/Avenir Next, body Avenir Next/Avenir/system-ui. Tidak ada file font yang didistribusikan. Pada produksi untuk anak, gunakan self-host font dari sumber resmi sesuai lisensi dan hapus import eksternal. Default 16px, lesson 18px desktop/16px mobile, line height 1.65. Tidak menggunakan tracking negatif berlebihan atau kapital pada paragraf.

| Token | Size / line-height / weight |
|---|---|
| heading | Fredoka, Arial Rounded MT Bold, Avenir Next, sans-serif |
| body family | Nunito, Avenir Next, Avenir, system-ui, sans-serif |
| admin heading | Nunito 800 |
| display | 56/1.12 600 |
| h1 | 40/1.18 600 |
| h2 | 30/1.23 600 |
| h3 | 22/1.3 600 |
| h4 | 18/1.4 600 |
| h5 | 16/1.4 600 |
| h6 | 14/1.4 600 |
| body | 16/1.65 500 |
| body-large | 18/1.65 500 |
| small | 14/1.5 |
| caption | 12/1.4 |
| button | 16/1.3 800 |
| label | 14/1.4 700 |

Preview `preview/identity.html` menampilkan spesimen aktual jika web font termuat. Ukuran heading responsif tetap mengikuti CSS.

## Layout dan motion
Spacing 4/8/12/16/24/32/48/64/96 px, radius 8/12/20/28/40/full; border 1px surface, 2px selected, focus 3px gelap dengan offset 4px. Shadow lembut 0 5px 0 #E7E1EC66; icon 16/20/24/32 px. Container 1200px, grid Bootstrap 12 kolom; 3 cards desktop, 2 bila sesuai tablet, 1 mobile. Breakpoints sm576 md768 lg992 xl1200 xxl1400; target viewport 1440/768/390. Admin sidebar 235px desktop, disclosure mobile. Table scroll internal dan tidak pada body. Touch min 44px. Z index base0 sticky100 overlay200 modal300 toast400. Motion 120–300ms easing cubic-bezier(.2,.7,.2,1), reduced motion meniadakan transisi nonesensial.

## World language
| World | Accent | Motif | Reuse |
|---|---|---|---|
| Coding | Lavender / #7864DB | Robot, panah, grid, variabel | World card, lesson, map |
| English | Butter #FFDA79 | Buku, bubble, pensil, hewan | Template identik, accent kuning |
| Science | Soft #CDEBC3 | Tumbuhan, planet, air | Template identik, accent hijau |

## Component catalog
Spesifikasi berikut adalah target production; tidak semua state atau varian memiliki mockup terpisah. Gunakan komponen Bootstrap sebagai struktur dan custom CSS untuk token.

### Navigation
| ID / nama | Tujuan | Visual / Bootstrap | Variants, state, interaction | Responsive / aksesibilitas |
|---|---|---|---|---|
| CMP-01 Public navbar | Identitas dan masuk; link informasi akun | navbar / container; token radius 12–24, border, focus ring | Logo, link, active, focus, wrap; menu ringkas | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-02 Explorer navbar | Beranda, Explore, Map, Progres, Profil | navbar; token radius 12–24, border, focus ring | Active label + underline; menu mobile ringkas | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-03 Mobile navigation | Akses lima tujuan tanpa overflow | nav / flex; token radius 12–24, border, focus ring | Wrap atau disclosure; urutan tab logis | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-04 Admin sidebar | 7 kelompok kerja | offcanvas / nav; token radius 12–24, border, focus ring | Active, collapsed disclosure; bukan daftar semua route | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-05 Breadcrumb | Kembali ke parent world/module | breadcrumb; token radius 12–24, border, focus ring | Link parent; halaman aktif teks | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-06 Tabs | Pisahkan resource/riwayat | nav-tabs; token radius 12–24, border, focus ring | Active, disabled, focus; keyboard jika widget tab | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-07 Pagination | Halaman data | pagination; token radius 12–24, border, focus ring | Prev/next, active page, disabled; aria-current | 44px target; keyboard native, label teks; stack mobile bila perlu |

### Buttons
| ID / nama | Tujuan | Visual / Bootstrap | Variants, state, interaction | Responsive / aksesibilitas |
|---|---|---|---|---|
| CMP-08 Primary | Aksi utama satu per area | btn primary; token radius 12–24, border, focus ring | Hover, press, focus, loading, disabled | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-09 Secondary | Aksi pendukung | btn outline-primary; token radius 12–24, border, focus ring | Default, hover, focus | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-10 Outline | Alternatif CTA | btn outline-primary; token radius 12–24, border, focus ring | Border, hover, focus | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-11 Ghost | Navigasi ringan | btn link; token radius 12–24, border, focus ring | Default, hover, focus | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-12 Icon | Flip / visibility | btn outline-secondary; token radius 12–24, border, focus ring | Label aksesibel, focus, pressed | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-13 Success action | Konfirmasi tersimpan | btn success; token radius 12–24, border, focus ring | Label tindakan + teks sukses | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-14 Destructive | Hapus preferensi/akun | btn danger; token radius 12–24, border, focus ring | Confirmation, pending, error | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-15 Disabled | Aksi belum tersedia | btn secondary; token radius 12–24, border, focus ring | Disabled native, alasan teks | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-16 Loading | Menunggu server | btn primary; token radius 12–24, border, focus ring | Spinner dekoratif + label, cegah double submit | 44px target; keyboard native, label teks; stack mobile bila perlu |

### Cards
| ID / nama | Tujuan | Visual / Bootstrap | Variants, state, interaction | Responsive / aksesibilitas |
|---|---|---|---|---|
| CMP-17 World | Katalog 3 world | card / lh-card; token radius 12–24, border, focus ring | Default, hover, focus, empty, ongoing; artwork + CTA | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-18 Module | Kelompok dua lesson | card / lh-card; token radius 12–24, border, focus ring | Collapsed / expanded, status | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-19 Lesson | Judul dan tujuan | card / lh-card; token radius 12–24, border, focus ring | Belum mulai, ongoing, selesai, archived historical | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-20 Continue learning | Pointer lesson aktif | card / lh-card; token radius 12–24, border, focus ring | Ada pointer, empty, archived fallback | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-21 Flashcard | Front/back | card / lh-card; token radius 12–24, border, focus ring | Flip, counter, disabled prev/next, repeat | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-22 Matching item | Pasangan data | card / lh-card; token radius 12–24, border, focus ring | Selected, matched, wrong, retry, disabled | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-23 Quiz | 5 soal formal | card / lh-card; token radius 12–24, border, focus ring | Start/resume/results, disabled jika tidak eligible | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-24 Assignment | Instruksi dan status | card / lh-card; token radius 12–24, border, focus ring | Draft form, submitted, graded, reopened | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-25 Recommendation | Saran dari service | card / lh-card; token radius 12–24, border, focus ring | Reason, no results; max 3 | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-26 Discovery | World status/minat | card / lh-card; token radius 12–24, border, focus ring | Unexplored, started, explored; no signal | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-27 Statistics | KPI admin | card / lh-card; token radius 12–24, border, focus ring | Loading, no data, actual count; no rank | 44px target; keyboard native, label teks; stack mobile bila perlu |

### Forms
| ID / nama | Tujuan | Visual / Bootstrap | Variants, state, interaction | Responsive / aksesibilitas |
|---|---|---|---|---|
| CMP-28 Text input | Username/nickname | form-control / form-check; token radius 12–24, border, focus ring | Default, focus, invalid, disabled | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-29 Password | Login dan change | form-control / form-check; token radius 12–24, border, focus ring | Default, show/hide, invalid, autocomplete | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-30 Search | Admin filter | form-control / form-check; token radius 12–24, border, focus ring | Empty, typed, no results | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-31 Select | World/filter | form-control / form-check; token radius 12–24, border, focus ring | Placeholder, selected, invalid | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-32 Radio | Quick check/quiz | form-control / form-check; token radius 12–24, border, focus ring | Selected, focus, disabled; group fieldset | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-33 Checkbox | Preferensi opsional | form-control / form-check; token radius 12–24, border, focus ring | Checked/unchecked, focus | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-34 Textarea | Tugas/feedback | form-control / form-check; token radius 12–24, border, focus ring | Empty, filled, invalid, max length | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-35 File upload | Tugas/lampiran | form-control / form-check; token radius 12–24, border, focus ring | Selected, rejected, uploading, retry | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-36 Validation message | Field error | form-control / form-check; token radius 12–24, border, focus ring | Inline message linked via aria-describedby | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-37 Visibility | Reveal password | form-control / form-check; token radius 12–24, border, focus ring | Pressed aria-pressed, accessible name | 44px target; keyboard native, label teks; stack mobile bila perlu |
| CMP-38 Confirm dialog | Delete/submit/reopen | form-control / form-check; token radius 12–24, border, focus ring | Modal, cancel, busy; return focus | 44px target; keyboard native, label teks; stack mobile bila perlu |

### Feedback
| ID / nama | Tujuan | Visual / Bootstrap | Variants, state, interaction | Responsive / aksesibilitas |
|---|---|---|---|---|
| CMP-39 Correct answer | Practice/matching | alert / lh-state; token radius 12–24, border, focus ring | Icon + text, explanation | Wrap teks; status bukan warna saja; aria-live hanya perubahan relevan |
| CMP-40 Incorrect answer | Retry tanpa shame | alert / lh-state; token radius 12–24, border, focus ring | Icon + text, retry/continue | Wrap teks; status bukan warna saja; aria-live hanya perubahan relevan |
| CMP-41 Success | Simpan backend sukses | alert / lh-state; token radius 12–24, border, focus ring | Text + icon, polite live | Wrap teks; status bukan warna saja; aria-live hanya perubahan relevan |
| CMP-42 Error | Gagal request | alert / lh-state; token radius 12–24, border, focus ring | Alasan aman, retry, preserve input | Wrap teks; status bukan warna saja; aria-live hanya perubahan relevan |
| CMP-43 Empty | Belum ada data | alert / lh-state; token radius 12–24, border, focus ring | Ilustrasi, alasan, pilihan berikut | Wrap teks; status bukan warna saja; aria-live hanya perubahan relevan |
| CMP-44 Loading | Network pending | alert / lh-state; token radius 12–24, border, focus ring | Label + spinner, aria-busy | Wrap teks; status bukan warna saja; aria-live hanya perubahan relevan |
| CMP-45 Skeleton | Page/data loading | alert / lh-state; token radius 12–24, border, focus ring | Static on reduced motion | Wrap teks; status bukan warna saja; aria-live hanya perubahan relevan |
| CMP-46 Toast | Notifikasi nonblocking | alert / lh-state; token radius 12–24, border, focus ring | Dismiss, polite live | Wrap teks; status bukan warna saja; aria-live hanya perubahan relevan |
| CMP-47 Alert | Informasi persisten | alert / lh-state; token radius 12–24, border, focus ring | Info/success/warning/error text | Wrap teks; status bukan warna saja; aria-live hanya perubahan relevan |
| CMP-48 Modal | Confirmation | alert / lh-state; token radius 12–24, border, focus ring | Focus trap, Escape, return focus | Wrap teks; status bukan warna saja; aria-live hanya perubahan relevan |
| CMP-49 Progress bar | Completion denominator | alert / lh-state; token radius 12–24, border, focus ring | Label angka, empty N/A | Wrap teks; status bukan warna saja; aria-live hanya perubahan relevan |
| CMP-50 Step indicator | 7 tahap | alert / lh-state; token radius 12–24, border, focus ring | Current number, label; no timer | Wrap teks; status bukan warna saja; aria-live hanya perubahan relevan |

## Accessibility
Gunakan heading semantik, link untuk navigasi dan button untuk mutasi, visible focus, label input eksplisit, alt text aktual, error inline, `aria-live` untuk feedback dan status save; jangan mengandalkan warna. Flashcard front/back hanya sisi aktif dibaca; matching keyboard klik/Enter/Space tanpa drag. Modal fokus dikembalikan. Status selesai tidak boleh diumumkan sebelum server sukses. Uji keyboard, screen reader, zoom 200%, reduced motion, kontras, dan viewport pada implementasi. Jangan memakai streak, leaderboard, autoplay, atau tekanan. Tokens tersedia JSON/CSS; prototype v1.1 memakai web font opsional untuk review; produksi wajib self-host dan tidak mengklaim WCAG compliance menyeluruh.
