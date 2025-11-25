import React from 'react';
import authService from '../services/authService';

const LoginPage = () => {
    const handleLogin = () => {
        authService.loginWithGoogle();
    };

    return (
        <div>
            <h1>Welcome to GBMail</h1>
            <p>Please log in to continue.</p>
            <button onClick={handleLogin}>
                Connect with Gmail
            </button>
        </div>
    );
};

export default LoginPage;
