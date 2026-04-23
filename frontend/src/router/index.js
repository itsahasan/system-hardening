import { createRouter, createWebHistory } from 'vue-router';
import { useAuth } from '../store/auth.js';
import ComicsView from '../views/ComicsView.vue';
import LoginView from '../views/LoginView.vue';
import ProfileView from '../views/ProfileView.vue';


const routes = [
  // Public: login only
  { path: '/login', component: LoginView, meta: { public: true } },

  // Redirect root based on auth
  { path: '/', redirect: '/comics' },

  // Friends + admins: browse comics
  {
    path: '/comics',
    component: ComicsView,
    meta: { requiresAuth: true },
  },

  // Admin + super_admin: manage users
  {
    path: '/admin/users',
    component: () => import('../views/UserListView.vue'),
    meta: { requiresAuth: true, requiresAdmin: true },
  },

  {
    path: '/profile',
    component: ProfileView,
    meta: { requiresAuth: true },

  }
];

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior: () => ({ top: 0 }),
});

router.beforeEach((to, _from, next) => {
  const { isLoggedIn, isAdmin } = useAuth();

  // Redirect logged-in users away from login page
  if (to.meta.public && isLoggedIn()) {
    return next('/comics');
  }

  // Protect authenticated routes
  if (to.meta.requiresAuth && !isLoggedIn()) {
    return next({ path: '/login', query: { redirect: to.fullPath } });
  }

  // Protect admin routes
  if (to.meta.requiresAdmin && !isAdmin()) {
    return next('/comics');
  }

  next();
});

export default router;
