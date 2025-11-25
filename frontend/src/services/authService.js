const API_URL = 'http://localhost:8080/api'; // Assuming the backend is running on port 8080

const authService = {
    loginWithGoogle: () => {
        window.location.href = `${API_URL}/auth/google/redirect.php`;
    },

    logout: () => {
        localStorage.removeItem('jwt_token');
    },

    getToken: () => {
        return localStorage.getItem('jwt_token');
    },

    saveToken: (token) => {
        localStorage.setItem('jwt_token', token);
    }
};

export default authService;
