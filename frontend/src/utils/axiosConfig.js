import axios from 'axios';

// Ensure cookies (session) are sent with requests to the backend
axios.defaults.withCredentials = true;

// Optionally set a baseURL if backend runs on a different host in production.
// For local dev we rely on Vite proxy, so keep baseURL empty.
// axios.defaults.baseURL = 'http://127.0.0.1:8000';

export default axios;
