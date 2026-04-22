import axios from 'axios';

const api = axios.create({
  baseURL: 'http://localhost:8081',
});

// ===============================
// Attach access token
// ===============================
api.interceptors.request.use(config => {
  const token = localStorage.getItem('token');

  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }

  return config;
});

// ===============================
// Refresh system state
// ===============================
let isRefreshing = false;
let refreshQueue = [];

// ===============================
// Response interceptor
// ===============================
api.interceptors.response.use(
  res => res,

  async err => {
    const originalRequest = err.config;

    // If 401 → try refresh token
    if (err.response?.status === 401 && !originalRequest._retry) {
      originalRequest._retry = true;

      // Queue requests while refreshing
      if (isRefreshing) {
        return new Promise((resolve, reject) => {
          refreshQueue.push({ resolve, reject });
        }).then(token => {
          originalRequest.headers.Authorization = `Bearer ${token}`;
          return api(originalRequest);
        });
      }

      isRefreshing = true;

      try {
        const refreshToken = localStorage.getItem('refresh_token');

        if (!refreshToken) throw new Error('No refresh token');

        const res = await axios.post('http://localhost:8081/refresh', {
          refresh_token: refreshToken
        });

        const newToken = res.data.token;

        // Save new token
        localStorage.setItem('token', newToken);

        // Update default header
        api.defaults.headers.Authorization = `Bearer ${newToken}`;

        // Resolve queued requests
        refreshQueue.forEach(p => p.resolve(newToken));
        refreshQueue = [];

        // Retry original request
        return api(originalRequest);

      } catch (e) {
        // logout if refresh fails
        refreshQueue.forEach(p => p.reject(e));
        refreshQueue = [];

        localStorage.removeItem('token');
        localStorage.removeItem('refresh_token');
        localStorage.removeItem('user');

        window.location.href = '/login';
      } finally {
        isRefreshing = false;
      }
    }

    return Promise.reject(err);
  }
);

export default api;