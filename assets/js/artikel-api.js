async function loadArtikel() {
    const container = document.getElementById("daftar-artikel");

    if (!container) return;

    container.textContent = "Memuat data...";

    try {
        const response = await fetch("/lab10_php_oop/api/artikel.php");
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Gagal mengambil artikel.");
        }

        container.innerHTML = "";

        if (result.data.length === 0) {
            container.textContent = "Belum ada artikel.";
            return;
        }

        result.data.forEach(function(artikel) {
            const item = document.createElement("article");

            const judul = document.createElement("h3");
            judul.textContent = artikel.judul;

            const isi = document.createElement("p");
            isi.textContent = artikel.isi;

            item.appendChild(judul);
            item.appendChild(isi);
            container.appendChild(item);
        });

    } catch (error) {
        container.textContent = error.message;
        console.error(error);
    }
}

// Mengirim artikel menggunakan POST
async function tambahArtikel(event) {
    event.preventDefault();

    const form = document.getElementById("form-artikel");
    const pesan = document.getElementById("pesan-api");

    const dataArtikel = {
        judul: document.getElementById("judul").value,
        isi: document.getElementById("isi").value
    };

    pesan.textContent = "Mengirim data...";

    try {
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');

        if (!csrfMeta || !csrfMeta.content) {
            throw new Error("Token CSRF tidak ditemukan.");
        }

        const response = await fetch("/lab10_php_oop/api/artikel.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": csrfMeta.content
            },
            body: JSON.stringify(dataArtikel)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Gagal menyimpan artikel.");
        }

        pesan.textContent = result.message;
        form.reset();

        await loadArtikel();

    } catch (error) {
        pesan.textContent = error.message;
    }
}

document.addEventListener("DOMContentLoaded", function() {
    loadArtikel();

    const form = document.getElementById("form-artikel");

    if (form) {
        form.addEventListener("submit", tambahArtikel);
    }
});