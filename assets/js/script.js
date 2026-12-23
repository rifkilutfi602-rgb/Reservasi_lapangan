// script.js - Perilaku halaman ArenaKu
document.addEventListener("DOMContentLoaded", function () {

    // 1. Konfirmasi sebelum kirim form (pakai atribut data-konfirmasi="pesan")
    document.querySelectorAll("form[data-konfirmasi]").forEach(function (form) {
        form.addEventListener("submit", function (e) {
            if (!window.confirm(form.dataset.konfirmasi)) {
                e.preventDefault();
            }
        });
    });

    // 2. Pencarian tabel langsung (input dengan data-tabel="id-tabel")
    var inputCari = document.querySelector("input[data-tabel]");
    if (inputCari) {
        var tabel = document.getElementById(inputCari.dataset.tabel);
        var baris = tabel ? Array.prototype.slice.call(tabel.querySelectorAll("tbody tr:not(.baris-kosong)")) : [];
        var pesanKosong = document.createElement("p");
        pesanKosong.className = "kosong-cari";
        pesanKosong.textContent = "Tidak ada data yang cocok dengan pencarian.";
        pesanKosong.hidden = true;
        if (tabel) { tabel.parentNode.appendChild(pesanKosong); }

        inputCari.addEventListener("input", function () {
            var kata = inputCari.value.trim().toLowerCase();
            var tampil = 0;
            baris.forEach(function (tr) {
                var cocok = tr.textContent.toLowerCase().indexOf(kata) !== -1;
                tr.hidden = !cocok;
                if (cocok) { tampil++; }
            });
            pesanKosong.hidden = !(baris.length > 0 && tampil === 0);
        });
    }

    // 3. Tombol lihat/sembunyikan password
    document.querySelectorAll("[data-lihat-password]").forEach(function (tombol) {
        tombol.addEventListener("click", function () {
            var input = document.getElementById(tombol.dataset.lihatPassword);
            var tersembunyi = input.type === "password";
            input.type = tersembunyi ? "text" : "password";
            tombol.textContent = tersembunyi ? "Sembunyikan" : "Lihat";
        });
    });

    // 4. Input angka saja (data-angka) dan huruf kapital (data-kapital)
    document.querySelectorAll("input[data-angka]").forEach(function (input) {
        input.addEventListener("input", function () {
            input.value = input.value.replace(/\D/g, "");
        });
    });
    document.querySelectorAll("input[data-kapital]").forEach(function (input) {
        input.addEventListener("input", function () {
            input.value = input.value.toUpperCase();
        });
    });

    // 5. Form reservasi: perkiraan biaya dan peringatan jam tutup
    var pilihLapangan = document.getElementById("lapangan_id");
    var pilihJam      = document.getElementById("jam_mulai");
    var pilihDurasi   = document.getElementById("durasi");
    var tampilan      = document.getElementById("estimasi");
    var infoJam       = document.getElementById("info-jam");
    if (pilihLapangan && pilihJam && pilihDurasi && tampilan) {
        var dua = function (n) { return (n < 10 ? "0" : "") + n; };
        var hitung = function () {
            var opsi   = pilihLapangan.options[pilihLapangan.selectedIndex];
            var harga  = parseInt(opsi ? opsi.dataset.harga : "0", 10) || 0;
            var mulai  = parseInt(pilihJam.value, 10) || 0;
            var durasi = parseInt(pilihDurasi.value, 10) || 0;
            var tutup  = parseInt(infoJam.dataset.tutup, 10);
            var selesai = mulai + durasi;

            tampilan.textContent = "Rp " + new Intl.NumberFormat("id-ID").format(harga * durasi);

            if (selesai > tutup) {
                infoJam.textContent = "Melewati jam tutup (" + dua(tutup) + ".00). Kurangi durasi atau majukan jam mulai.";
                infoJam.className = "info-jam info-jam-salah";
            } else {
                infoJam.textContent = "Waktu main: " + dua(mulai) + ".00 - " + dua(selesai) + ".00";
                infoJam.className = "info-jam";
            }
        };
        pilihLapangan.addEventListener("change", hitung);
        pilihJam.addEventListener("change", hitung);
        pilihDurasi.addEventListener("change", hitung);
        hitung();
    }

    // 6. Pesan sukses hilang sendiri setelah beberapa detik
    var sukses = document.querySelector(".alert-sukses");
    if (sukses) {
        setTimeout(function () { sukses.hidden = true; }, 5000);
    }
});
