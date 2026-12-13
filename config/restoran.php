<?php

/*
 * Data tampilan Restoran CN (tahap 1).
 * Nanti di tahap 3 menu & kotak dipindah ke database; sementara dibaca dari sini.
 * Nama file gambar PNG/SVG sama persis dengan kode asli (folder public/assets).
 */

return [

    'nav' => [
        ['BERANDA', '#beranda'],
        ['MENU', '#menu'],
        ['PILIHAN CHEF', '#pilihan-chef'],
        ['DESSERT', '#dessert'],
        ['CARA PESAN', '#cara-pesan'],
    ],

    'menu' => [
        ['id' => 'crimson', 'number' => '01', 'short' => 'Crimson', 'title' => 'Crimson Nigiri', 'image' => '83ab5.png', 'type' => 'NIGIRI', 'card_tone' => 'text-[#a32e43]', 'description' => 'Tuna akami, wasabi, acar jahe, dan shoyu.', 'guide' => 'Potongan tuna di atas nasi', 'guide_type' => 'NIGIRI'],
        ['id' => 'emerald', 'number' => '02', 'short' => 'Emerald', 'title' => 'Emerald Roll', 'image' => '4f71d.png', 'type' => 'ROLL', 'card_tone' => 'text-[#335a42]', 'description' => 'Salmon, mentimun, dan alpukat dengan glasir unagi.', 'guide' => 'Nori, salmon, dan alpukat', 'guide_type' => 'ROLL', 'second' => 'Roll', 'feature' => 'Salmon dan mentimun dibalut nori, lalu dilapisi irisan alpukat dan glasir unagi yang manis.', 'ingredients' => 'SALMON  /  ALPUKAT  /  GLASIR UNAGI', 'tone' => 'bg-[#19372b]', 'accent' => 'text-[#cfdec0]', 'rule' => 'border-[#638571]'],
        ['id' => 'golden', 'number' => '03', 'short' => 'Golden', 'title' => 'Golden Crunch', 'image' => 'e889b.png', 'type' => 'TEMPURA ROLL', 'card_tone' => 'text-[#885420]', 'description' => 'Udang tempura, alpukat, dan mayo pedas.', 'guide' => 'Udang dengan lapisan panko', 'guide_type' => 'TEMPURA', 'second' => 'Crunch', 'feature' => 'Udang tempura berbalut panko berpadu dengan alpukat lembut dan mayo pedas.', 'ingredients' => 'UDANG TEMPURA  /  ALPUKAT  /  MAYO PEDAS', 'tone' => 'bg-[#462d1e]', 'accent' => 'text-[#f1c888]', 'rule' => 'border-[#9a7751]'],
        ['id' => 'midnight', 'number' => '04', 'short' => 'Midnight', 'title' => 'Midnight Roll', 'image' => '8ced6.png', 'type' => 'ROLL BERAS HITAM', 'card_tone' => 'text-[#51546b]', 'description' => 'Beras hitam, salmon, alpukat, wijen hitam, dan tobiko.', 'guide' => 'Wijen hitam dan tobiko', 'guide_type' => 'BERAS HITAM', 'second' => 'Roll', 'feature' => 'Beras hitam membalut salmon dan alpukat, dengan taburan wijen hitam dan tobiko.', 'ingredients' => 'BERAS HITAM  /  SALMON  /  TOBIKO', 'tone' => 'bg-[#24252e]', 'accent' => 'text-[#cbc6e5]', 'rule' => 'border-[#6b6c80]'],
    ],

    'boxes' => [
        ['quantity' => '04', 'name' => 'Kotak kecil', 'details' => '4 cookie', 'price' => 'Rp 100.000', 'note' => 'Untuk coba-coba', 'image' => 'eac8f.png', 'shadow' => 'cf831.svg', 'shadow_width' => 327, 'shadow_position' => 'left-[5.3%]', 'image_position' => 'left-[12.4%] w-[43.7%] h-[63.3%]', 'color' => 'text-[#e7a1b1]'],
        ['quantity' => '06', 'name' => 'Kotak harian', 'details' => '6 cookie · Rp150.000', 'price' => 'Rp 150.000', 'note' => 'Untuk di rumah', 'image' => '6851e.png', 'shadow' => '14c6a.svg', 'shadow_width' => 346, 'shadow_position' => 'left-[8.8%]', 'image_position' => 'left-[15.9%] w-[47.1%] h-[92.6%]', 'color' => 'text-[#d9a064]'],
        ['quantity' => '12', 'name' => 'Kotak pesta', 'details' => '12 cookie', 'price' => 'Rp 280.000', 'note' => 'Untuk kantor atau hantaran', 'image' => '1d694.png', 'shadow' => 'c7022.svg', 'shadow_width' => 502, 'shadow_position' => '-left-[1.4%]', 'image_position' => 'left-[5.7%] w-[74.7%] h-[78.7%]', 'color' => 'text-[#8a5a47]'],
    ],

    'flavors' => [
        ['dca2e.png', 'Classic'],
        ['1703c.png', 'Red Velvet'],
        ['4533e.png', 'Caramel'],
        ['c6504.png', 'Cokelat garam laut'],
        ['44ffd.png', 'Matcha'],
        ['40398.png', 'Marshmallow'],
    ],

    'order_steps' => [
        ['Susun kotakmu', 'Pilih isi 4, 6 atau 12, lalu klik rasa yang kamu mau. Campur boleh, satu rasa semua juga boleh.', 'bg-[#f3c2cc]'],
        ['Masuk ke papan dapur', 'Begitu kamu kirim, pesananmu ada di papan dapur: harinya, jamnya, dan catatanmu.', 'bg-[#f6e3b8]'],
        ['Dipanggang di hari yang kamu pilih', 'Tidak ada yang menunggu di rak. Cookie-mu masuk oven untuk hari yang kamu pilih.', 'bg-[#fffaf6]'],
        ['Dikemas tangan, diambil atau diantar', 'Ambil di dapur kami, atau kami antar sampai depan pintu.', 'bg-[#e7a1b1]'],
    ],

    'posts' => [
        ['label' => 'RASA MINGGU INI', 'title' => 'Red Velvet', 'image' => '1703c.png', 'bg' => 'bg-[#edb0be]', 'position' => 'left-[29%] top-[32%] w-[86%]'],
        ['label' => 'KOTAK KECIL', 'title' => 'Isi 4', 'price' => 'Rp 100.000', 'image' => 'eac8f.png', 'bg' => 'bg-[#fbf5ee]', 'position' => 'left-[38%] top-[29%] h-[76%] w-[55%]'],
        ['label' => 'PAGI INI', 'title' => 'Baru keluar oven', 'image' => '67e23.png', 'bg' => 'bg-[#3a1f17] text-white', 'position' => 'inset-0 size-full', 'cover' => true],
        ['label' => 'KOTAK HARIAN', 'title' => 'Isi 6', 'price' => 'Rp 150.000', 'image' => '6851e.png', 'bg' => 'bg-[#f6e3b8]', 'position' => 'left-[52.5%] top-[29%] h-[76%] w-[40.5%]'],
        ['label' => 'KEMBALI LAGI', 'title' => 'Matcha', 'image' => '44ffd.png', 'bg' => 'bg-[#cbd8b4]', 'position' => 'left-[29%] top-[32%] w-[86%]'],
    ],

];