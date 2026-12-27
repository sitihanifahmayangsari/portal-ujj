---
name: "UT Nusantara Digital — Design System"
description: "Sistem desain bersih, modern, dan ramah untuk portal Universitas Nusantara Jarak Jauh dengan dominasi biru tua akademis dan aksen kuning cerah."
---

## Overview

**Universitas Nusantara Jarak Jauh (UNJJ)** adalah universitas jarak jauh modern yang mengutamakan aksesibilitas, kejelasan informasi, dan kehangatan komunitas belajar daring. Sistem desain ini memadukan wibawa akademis (**biru tua**) dengan energi optimis (**kuning keemasan**) di atas latar terang yang lega dan mudah dipindai.

- **Gaya Visual:** Corporate / Modern dengan pendekatan tata letak bersih berbasis grid, ruang putih lega, dan hierarki tipografi yang tegas.
- **Target Pengguna:** Calon mahasiswa, mahasiswa aktif jarak jauh, masyarakat umum pencari informasi kampus, serta administrator portal akademik.
- **Bahasa:** Bahasa Indonesia baku yang komunikatif, ramah, dan bebas jargon teknis.

## Colors

Palet warna menggunakan **Biru Tua Akademis** sebagai warna utama untuk membangun kepercayaan dan keterbacaan tinggi, dipadukan dengan **Kuning Nusantara** sebagai aksen energik untuk penekanan CTA, lencana kategori, dan sorotan penting.

- **Primary & Primary Container:** Biru tua untuk header, tombol aksi utama, tautan aktif, dan sidebar dashboard.
- **Accent & Secondary Container:** Kuning cerah untuk tombol sorotan di atas latar biru tua, indikator aktif, serta lencana pengumuman.
- **Surface Hierarchy:** Lapisan permukaan netral sejuk (`surface`, `surface-container-low`, `surface-container`) untuk memisahkan bagian halaman tanpa garis batas berlebih.

```yaml
colors:
  accent: "#F5B700"
  on-accent: "#001C40"
  success: "#146C2E"
  on-success: "#FFFFFF"
  success-container: "#D3F2DC"
  on-success-container: "#0B461B"
  warning: "#795900"
  on-warning: "#FFFFFF"
  warning-container: "#FFEFD5"
  on-warning-container: "#402D00"
  light:
    primary: "#001C40"
    on-primary: "#FFFFFF"
    primary-container: "#13315C"
    on-primary-container: "#D7E3FF"
    secondary: "#795900"
    on-secondary: "#FFFFFF"
    secondary-container: "#FEBF14"
    on-secondary-container: "#261A00"
    tertiary: "#2C4773"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#D7E3FF"
    on-tertiary-container: "#001B3E"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FAF9FD"
    on-background: "#1A1B1F"
    surface: "#FAF9FD"
    surface-dim: "#DAD9DE"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F4F3F7"
    surface-container: "#EEEDF1"
    surface-container-high: "#E9E7EC"
    surface-container-highest: "#E3E2E6"
    on-surface: "#1A1B1F"
    surface-variant: "#E0E2EC"
    on-surface-variant: "#44474F"
    outline: "#747780"
    outline-variant: "#C4C6D0"
    inverse-surface: "#2F3034"
    inverse-on-surface: "#F1F0F4"
    inverse-primary: "#ADC7FB"
  dark:
    primary: "#ADC7FB"
    on-primary: "#12305B"
    primary-container: "#13315C"
    on-primary-container: "#D7E3FF"
    secondary: "#FFD889"
    on-secondary: "#402D00"
    secondary-container: "#F5B700"
    on-secondary-container: "#261A00"
    tertiary: "#92ACDE"
    on-tertiary: "#001B3E"
    tertiary-container: "#2C4773"
    on-tertiary-container: "#D7E3FF"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#121316"
    on-background: "#E3E2E6"
    surface: "#121316"
    surface-dim: "#121316"
    surface-bright: "#38393C"
    surface-container-lowest: "#0D0E11"
    surface-container-low: "#1A1B1F"
    surface-container: "#1E1F23"
    surface-container-high: "#292A2D"
    surface-container-highest: "#343538"
    on-surface: "#E3E2E6"
    surface-variant: "#44474F"
    on-surface-variant: "#C4C6D0"
    outline: "#8E909A"
    outline-variant: "#44474F"
    inverse-surface: "#E3E2E6"
    inverse-on-surface: "#2F3034"
    inverse-primary: "#445F8C"
```

## Typography

Sistem tipografi mengutamakan keterbacaan tinggi di desktop maupun ponsel. **Wix Madefor Display** digunakan untuk judul dan tajuk agar terasa modern dan berkarakter, sementara **Instrument Sans** digunakan untuk teks isi, formulir, dan tabel data karena bentuk hurufnya yang bersih dan terbuka. **Source Code Pro** dipakai untuk kode mata kuliah, NIM, atau angka tabular teknis.

```yaml
typography:
  display-lg:
    fontFamily: "Wix Madefor Display"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Wix Madefor Display"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Wix Madefor Display"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Wix Madefor Display"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Wix Madefor Display"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 36px
    letterSpacing: -0.15px
  headline-sm:
    fontFamily: "Wix Madefor Display"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Instrument Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 17px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Instrument Sans"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.3px
  mono-sm:
    fontFamily: "Source Code Pro"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **12-Column Max-Width Grid** (`max-w-7xl`, maksimal 1280px) pada desktop dengan margin horizontal `24px–32px`, dan **Single-Column Fluid Grid** pada mobile (`390px`) dengan padding horizontal `16px`. Skala spasi berbasis kelipatan `4px` dan `8px` menjaga ritme vertikal yang konsisten antar bagian halaman.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 40px
  section-lg: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui **lapisan permukaan tonal** (`surface` → `surface-container-low` → `surface-container-lowest`) dan garis tepi halus (`outline-variant`) alih-alih bayangan berat. Bayangan lembut hanya dipakai pada elemen melayang seperti dropdown atau modal dialog, dan seluruh kartu berita, program studi, atau ringkasan metrik menggunakan permukaan bersih dengan batas tipis `1px` agar tetap ringan dan ramah.

## Shapes

Sudut membulat memberikan kesan ramah dan modern tanpa mengorbankan ketegasan institusi pendidikan. Tombol, kolom input, dan lencana memakai radius sedang (`8px`–`12px`), sementara kartu konten dan panel utama memakai radius lebih besar (`16px`).

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Transisi berlangsung cepat, halus, dan fungsional. Perubahan status hover tombol atau akordion merespons dalam `150ms`, sedangkan pembukaan panel atau drawer menggunakan kurva deselerasi `220ms`. Tidak ada animasi dekoratif yang berulang terus-menerus.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada Bahasa:** Ramah, jelas, informatif, dan profesional dalam **Bahasa Indonesia**. Hindari kalimat kaku berlebihan atau istilah Inggris yang tidak perlu jika ada padanan bahasa Indonesia yang lazim.
- **Kapitalisasi:** *Title Case* untuk judul halaman, nama program studi, dan tautan navigasi; *Sentence case* untuk paragraf, pertanyaan FAQ, dan pesan bantu.
- **Label Tombol:** Gunakan frasa kata kerja yang jelas tujuannya, seperti *"Daftar Sekarang"*, *"Cari Pertanyaan"*, *"Tambah FAQ"*, *"Simpan Perubahan"*, dan *"Masuk ke Dashboard"*.
- **Format Angka & Tanggal:** Gunakan format Indonesia (`12 Desember 2026`, `18.420 Mahasiswa`, `Rp 1.850.000`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Accordion** → `@components/accordion.html` — `accordion-single`, `accordion-group`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
