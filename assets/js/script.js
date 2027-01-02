document.addEventListener("DOMContentLoaded", () => {
  // Menu di layar kecil
  const toggle = document.querySelector("[data-nav-toggle]");
  const nav = document.querySelector("[data-nav]");
  if (toggle && nav) {
    toggle.addEventListener("click", () => {
      const isOpen = nav.classList.toggle("is-open");
      toggle.setAttribute("aria-expanded", String(isOpen));
    });
  }

  // Konfirmasi link (Logout, Hapus)
  document.querySelectorAll("[data-confirm]").forEach((el) => {
    el.addEventListener("click", (event) => {
      if (!window.confirm(el.getAttribute("data-confirm") || "Yakin lanjutkan?")) {
        event.preventDefault();
      }
    });
  });

  // Konfirmasi form (Selesai, Batalkan)
  document.querySelectorAll("form[data-konfirmasi]").forEach((form) => {
    form.addEventListener("submit", (event) => {
      if (!window.confirm(form.getAttribute("data-konfirmasi"))) {
        event.preventDefault();
      }
    });
  });

  // Nomor HP hanya angka
  document.querySelectorAll("[data-angka]").forEach((input) => {
    input.addEventListener("input", () => {
      input.value = input.value.replace(/\D/g, "");
    });
  });

  // Perkiraan total biaya
  const lapangan = document.getElementById("lapangan_id");
  const durasi = document.getElementById("durasi");
  const estimasi = document.getElementById("estimasi");
  if (lapangan && durasi && estimasi) {
    const hitung = () => {
      const harga = Number(lapangan.options[lapangan.selectedIndex]?.dataset.harga || 0);
      const total = harga * Number(durasi.value || 0);
      estimasi.textContent = "Rp " + total.toLocaleString("id-ID");
    };
    lapangan.addEventListener("change", hitung);
    durasi.addEventListener("change", hitung);
    hitung();
  }

  // Pencarian tabel
  document.querySelectorAll("[data-tabel]").forEach((input) => {
    const tabel = document.getElementById(input.dataset.tabel);
    if (!tabel) return;
    input.addEventListener("input", () => {
      const kata = input.value.trim().toLowerCase();
      tabel.querySelectorAll("tbody tr:not(.baris-kosong)").forEach((baris) => {
        baris.style.display = baris.textContent.toLowerCase().includes(kata) ? "" : "none";
      });
    });
  });
});