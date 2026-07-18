/**
 * SmartCafe API Helper
 * File ini dipakai bersama oleh semua halaman HTML frontend
 */

const API_BASE = 'http://localhost:8000/api';

/**
 * Ambil token dari localStorage
 */
function getToken() {
  return localStorage.getItem('smartcafe_token');
}

/**
 * Ambil data user yang sedang login
 */
function getUser() {
  return JSON.parse(localStorage.getItem('smartcafe_user') || 'null');
}

/**
 * Logout: hapus token lokal & panggil API logout
 */
async function logout() {
  const token = getToken();
  if (token) {
    try {
      await fetch(`${API_BASE}/logout`, {
        method: 'POST',
        headers: {
          'Authorization': `Bearer ${token}`,
          'Accept': 'application/json',
        },
      });
    } catch (e) { /* abaikan error network saat logout */ }
  }
  localStorage.removeItem('smartcafe_token');
  localStorage.removeItem('smartcafe_user');
  window.location.href = '../login.html';
}

/**
 * Helper fetch dengan token otomatis
 */
async function apiFetch(endpoint, options = {}) {
  const token = getToken();
  const headers = {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
    ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
    ...(options.headers || {}),
  };

  const response = await fetch(`${API_BASE}${endpoint}`, {
    ...options,
    headers,
  });

  if (response.status === 401) {
    // Token expired / tidak valid → redirect ke login
    localStorage.removeItem('smartcafe_token');
    localStorage.removeItem('smartcafe_user');
    window.location.href = '../login.html';
    return;
  }

  return response;
}

/**
 * Format angka ke Rupiah
 */
function formatRupiah(angka) {
  return 'Rp' + Number(angka).toLocaleString('id-ID', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  });
}

/**
 * Cek apakah user sudah login, jika tidak redirect ke login
 */
function requireAuth(allowedRoles = null) {
  const token = getToken();
  const user  = getUser();

  if (!token || !user) {
    window.location.href = '../login.html';
    return false;
  }

  if (allowedRoles && !allowedRoles.includes(user.role)) {
    alert('Akses ditolak. Role Anda tidak diizinkan untuk halaman ini.');
    window.location.href = '../login.html';
    return false;
  }

  return true;
}
