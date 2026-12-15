# Animation specification

P0 01–09; P1 10–15 hanya setelah P0 stabil. Tidak ada audio autoplay, flash, shake yang menyalahkan, atau blocking animation. Durasi pendek dengan easing cubic-bezier(.2,.7,.2,1), komposisi GPU bila transform/opacity. Jangan memakai GSAP/Lottie kecuali ada kebutuhan nyata. Prototype menggunakan CSS hover/press, swap state dan reduced-motion; flip 3D, progress transition, mascot micro-animation dan animasi P1 masih handoff, bukan semuanya terimplementasi.

| ID | Interaksi | Trigger | Initial → end | ms | Approach | Reduced motion / fallback |
|---|---|---|---|---:|---|---|
| ANI-01 | Button hover/press | Hover atau pointer down | Scale 1 → 0.98 / warna hover | 120 | CSS transition | No movement, color + focus |
| ANI-02 | Card hover/focus | Pointer/focus | Border/focus ring, shadow sedikit | 180 | CSS transition | Ring langsung |
| ANI-03 | Flashcard flip | Balik | Front → back | 240 | CSS transform rotateY + hidden side | Ganti teks langsung |
| ANI-04 | Step transition | Next/back | Opacity 0.9 → 1 | 180 | CSS transition | Swap content langsung |
| ANI-05 | Progress update | Completion success | Bar lama → baru | 300 | CSS width/transform | Bar update langsung + text |
| ANI-06 | Matching selection | Pilih | Border dan selected label | 120 | CSS class | Langsung, aria-pressed |
| ANI-07 | Answer feedback | Response | Teks/ikon muncul | 180 | CSS opacity | Teks langsung, aria-live |
| ANI-08 | Loading | Request pending | Spinner + label | 240 | CSS keyframes, pending state | Label statis |
| ANI-09 | Mascot response | Feedback/open | Pose berubah, tilt ≤ 4° | 180 | SVG swap / CSS | Pose statis |
| ANI-10 | Scroll reveal P1 | Visible | Opacity/translate 8px → normal | 240 | IntersectionObserver | Konten langsung |
| ANI-11 | Floating P1 | Decorative | Translate ±4px | 3000 | CSS keyframes | Statis |
| ANI-12 | Idle mascot P1 | Idle | Breath scale 1–1.02 | 3000 | CSS keyframes | Statis |
| ANI-13 | Confetti P1 | Completion optional | One short burst | 600 | CSS, no flashing | Icon only |
| ANI-14 | Page transition P1 | Navigation | Fade | 240 | CSS transition | Langsung |
| ANI-15 | Coding grid P1 | Command | Move one visual step | 300 | CSS transform | Instant with textual step |

Performance: jangan animasikan layout kompleks, jangan jalankan animasi offscreen; server error tidak ditampilkan sebagai salah jawaban. `prefers-reduced-motion` mematikan transisi dan animasi, fokus tetap terlihat. Status disampaikan lewat teks dan aria-live, bukan animasi saja.
