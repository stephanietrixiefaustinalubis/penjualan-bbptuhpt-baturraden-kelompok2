{{-- Gaya khusus halaman Modul 4, mengikuti desain form dan status pesanan. Layout bersama tidak diubah. --}}
<style>
    :root { --pm-tua:#384929; --pm-gelap:#11180b; --pm-krem:#f3f6e8; --pm-muda:#e3e8d0; --pm-garis:#dfe4d0; --pm-coklat:#7b5a39 }
    body { background:var(--pm-krem); color:#1f2a14 }

    header.utama { background:var(--pm-gelap); padding:18px 0 }
    header.utama .wadah, main.wadah { max-width:1100px; padding-top:0; padding-bottom:0 }
    header.utama .wadah { display:flex; flex-wrap:wrap; align-items:center; gap:6px 10px }
    header.utama strong { font-size:17px }
    main.wadah { padding-bottom:40px }
    main.wadah > .sukses, main.wadah > .galat { margin-top:16px; border-radius:10px }

    .pm-hero { margin:0 calc(50% - 50vw); padding:34px calc(50vw - 50%) 62px; color:#fff; border-radius:0 0 28px 28px;
        background:linear-gradient(90deg,rgba(17,24,11,.85),rgba(17,24,11,.25)), url('/img/hero-permohonan.jpg') center/cover, linear-gradient(135deg,#1d2a12,#5c7a3a) }
    .pm-hero h1 { font-size:34px; font-weight:800 }
    .pm-hero p { max-width:520px; margin:6px 0 0; opacity:.9 }

    .pm-stepper { position:relative; display:flex; align-items:center; gap:10px; margin:-30px 0 24px; padding:14px 20px;
        background:#fff; border-radius:16px; box-shadow:0 8px 24px rgba(40,55,25,.10); overflow-x:auto; list-style:none }
    .pm-stepper li { display:flex; align-items:center; gap:8px; white-space:nowrap; font-size:13px; color:#6b7160 }
    .pm-stepper li + li { flex:1 }
    .pm-stepper li + li::before { content:""; flex:1; min-width:18px; height:2px; background:var(--pm-garis) }
    .pm-stepper b { display:grid; place-items:center; width:28px; height:28px; border-radius:50%; border:2px solid #b9a78f; font-size:12px }
    .pm-stepper li.aktif { color:#1f2a14; font-weight:700 }
    .pm-stepper li.aktif b { background:var(--pm-tua); border-color:var(--pm-tua); color:#fff }
    .pm-stepper li.aktif::before { background:var(--pm-tua) }

    .pm-grid { display:grid; grid-template-columns:minmax(0,2fr) minmax(0,1fr); gap:24px; align-items:start }
    .kartu { background:#fff; border:1px solid var(--pm-garis); border-radius:16px; padding:22px; margin-bottom:18px; box-shadow:0 8px 24px rgba(40,55,25,.07) }
    .kartu h3 { margin:0 0 14px; font-size:17px }
    .pm-dua { display:grid; grid-template-columns:1fr 1fr; gap:0 14px }
    .kolom label { font-size:13px }
    .kolom input, .kolom select, .kolom textarea, form.pm-saring input, form.pm-saring select { width:100%; max-width:none; padding:11px 14px; background:#fbfcf6; border:1px solid var(--pm-garis); border-radius:10px; font:inherit }
    .tombol { display:inline-block; padding:12px 22px; border-radius:10px; font-weight:700; text-decoration:none }
    .pm-penuh { width:100%; margin-bottom:10px; text-align:center }
    .pm-batal { background:var(--pm-coklat) }
    .pm-catatan { background:var(--pm-muda); border-radius:10px; padding:12px; font-size:13px }
    .pm-rinci { display:grid; grid-template-columns:130px 1fr; gap:8px 12px; font-size:14px }
    .pm-rinci dt { color:#6b7160 }
    .pm-rinci dd { margin:0; font-weight:600 }
    .pm-tengah { max-width:520px; margin:-30px auto 24px; position:relative; text-align:center }
    .pm-centang { display:grid; place-items:center; width:64px; height:64px; margin:0 auto 10px; border-radius:50%; background:var(--pm-muda); font-size:30px }
    table { background:#fff; border-radius:12px; overflow:hidden }
    th, td { border:0; border-bottom:1px solid var(--pm-garis); padding:12px }

    .pm-kaki { margin:40px calc(50% - 50vw) -40px; padding:30px calc(50vw - 50%); background:var(--pm-gelap); color:#c9cfbc; font-size:13px }
    .pm-kaki strong { color:#fff; font-size:15px }

    .isi-admin .kartu { max-width:760px }
    .isi-admin form.pm-saring { display:flex; flex-wrap:wrap; gap:10px; max-width:none }
    .isi-admin form.pm-saring input, .isi-admin form.pm-saring select { width:auto }

    @media (max-width:760px) {
        .pm-grid, .pm-dua { grid-template-columns:1fr }
        .pm-hero h1 { font-size:26px }
    }
</style>