// src/store/auth.js — reactive auth state shared across the app
import { reactive } from 'vue';

const state = reactive({
  token: localStorage.getItem('token') || null,
  user: safeParse(localStorage.getItem('user')),
});

function safeParse(value) {
  try {
    if (!value || value === 'undefined') return null;
    return JSON.parse(value);
  } catch (e) {
    return null;
  }
}

export function useAuth() {
  function login(token, user) {
    state.token = token;
    state.user = user;
    localStorage.setItem('token', token);
    localStorage.setItem('user', JSON.stringify(user));
  }

  function logout() {
    state.token = null;
    state.user = null;
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    localStorage.removeItem('refresh_token');

  }


  function updateUser(user) {
    state.user = user;
    localStorage.setItem('user', JSON.stringify(user));
  }



  const isLoggedIn = () => !!state.token;
  const role = () => state.user?.role || null;
  const isSuperAdmin = () => state.user?.role === 'super_admin';
  const isAdmin = () => ['super_admin', 'admin'].includes(state.user?.role);
  const isFriends = () => ['super_admin', 'admin', 'friends'].includes(state.user?.role);

  return { state, login, logout, updateUser, isLoggedIn, role, isSuperAdmin, isAdmin, isFriends };
}
