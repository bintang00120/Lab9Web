/**
 * assets/js/artikel-api.js - Praktikum 12
 * Konfigurasi dibaca dari <div id="api-config" data-base="..." data-csrf="...">
 * pada halaman api-demo.php, jadi prefix folder hanya diubah di satu tempat.
 */
(function () {
  'use strict';

  const config = document.getElementById('api-config');
  const BASE = config ? config.dataset.base : '/Lab10Web';
  const CSRF = config ? config.dataset.csrf : '';
  const API_URL = BASE + '/api/artikel.php';

  const container = document.getElementById('daftar-artikel');
  const form = document.getElementById('form-artikel');
  const pesan = document.getElementById('pesan-api');
  const inputId = document.getElementById('artikel-id');
  const inputJudul = document.getElementById('judul');
  const inputIsi = document.getElementById('isi');
  const tombolSimpan = document.getElementById('tombol-simpan');
  const tombolBatal = document.getElementById('tombol-batal');

  // ---------- Fungsi bantu ----------
  async function request(url, options = {}) {
    const response = await fetch(url, {
      credentials: 'same-origin', // kirim cookie session
      ...options,
    });
    let result = null;
    try {
      result = await response.json();
    } catch (e) {
      throw new Error('Respons server bukan JSON yang valid (HTTP ' + response.status + ')');
    }
    if (!response.ok || result.success === false) {
      throw new Error(result.message || 'HTTP ' + response.status);
    }
    return result;
  }

  function jsonOptions(method, payload) {
    return {
      method: method,
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': CSRF,
      },
      body: JSON.stringify(payload),
    };
  }

  function tampilPesan(teks, error = false) {
    pesan.textContent = teks;
    pesan.className = error ? 'pesan-error' : 'pesan-ok';
  }

  function resetForm() {
    form.reset();
    inputId.value = '';
    tombolSimpan.textContent = 'Simpan Artikel';
    tombolBatal.hidden = true;
  }

  // ---------- GET: tampilkan daftar ----------
  async function loadArtikel() {
    container.textContent = 'Memuat data...'; // loading state
    try {
      const result = await request(API_URL);
      container.replaceChildren();

      if (result.data.length === 0) { // empty state
        container.textContent = 'Belum ada artikel.';
        return;
      }

      result.data.forEach((artikel) => {
        const item = document.createElement('article');
        const judul = document.createElement('h3');
        const isi = document.createElement('p');
        const aksi = document.createElement('div');
        const btnEdit = document.createElement('button');
        const btnHapus = document.createElement('button');

        // textContent => HTML dari data tampil sebagai teks (aman dari XSS)
        judul.textContent = artikel.judul;
        isi.textContent = artikel.isi;

        btnEdit.type = 'button';
        btnEdit.textContent = 'Edit';
        btnEdit.addEventListener('click', () => mulaiEdit(artikel));

        btnHapus.type = 'button';
        btnHapus.textContent = 'Hapus';
        btnHapus.addEventListener('click', () => hapusArtikel(artikel));

        aksi.append(btnEdit, btnHapus);
        item.append(judul, isi, aksi);
        container.appendChild(item);
      });
    } catch (error) { // error state
      container.textContent = 'Gagal memuat data: ' + error.message;
      console.error(error);
    }
  }

  // ---------- Edit (isi form dengan data lama) ----------
  function mulaiEdit(artikel) {
    inputId.value = artikel.id;
    inputJudul.value = artikel.judul;
    inputIsi.value = artikel.isi;
    tombolSimpan.textContent = 'Perbarui Artikel';
    tombolBatal.hidden = false;
    inputJudul.focus();
  }

  // ---------- DELETE ----------
  async function hapusArtikel(artikel) {
    if (!window.confirm('Hapus artikel "' + artikel.judul + '"?')) {
      return;
    }
    tampilPesan('Menghapus data...');
    try {
      const result = await request(
        API_URL + '?id=' + encodeURIComponent(artikel.id),
        jsonOptions('DELETE', {})
      );
      tampilPesan(result.message);
      await loadArtikel();
    } catch (error) {
      tampilPesan('Gagal: ' + error.message, true);
    }
  }

  // ---------- POST / PUT: submit form ----------
  form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const payload = {
      judul: inputJudul.value.trim(),
      isi: inputIsi.value.trim(),
    };
    const sedangEdit = inputId.value !== '';

    tampilPesan('Mengirim data...');
    try {
      const result = sedangEdit
        ? await request(
            API_URL + '?id=' + encodeURIComponent(inputId.value),
            jsonOptions('PUT', payload)
          )
        : await request(API_URL, jsonOptions('POST', payload));

      tampilPesan(result.message);
      resetForm();
      await loadArtikel();
    } catch (error) {
      tampilPesan('Gagal: ' + error.message, true);
    }
  });

  tombolBatal.addEventListener('click', resetForm);

  document.addEventListener('DOMContentLoaded', loadArtikel);
})();
