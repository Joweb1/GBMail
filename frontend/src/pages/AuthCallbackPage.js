import React, { useEffect } from 'react';
import { useLocation, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';

const AuthCallbackPage = () => {
    const { login } = useAuth();
    const location = useLocation();
    const navigate = useNavigate();

    useEffect(() => {
        const params = new URLSearchParams(location.search);
        const token = params.get('token');
        const error = params.get('error');

        if (token) {
            login(token);
            navigate('/dashboard'); // Redirect to a protected dashboard page
        } else if (error) {
            console.error("Authentication error:", error);
            navigate('/login'); // Redirect to login on error
        } else {
            // Should not happen
            navigate('/login');
        }
    }, [login, location, navigate]);

    return (
        <div>
            <p>Loading...</p>
        </div>
    );
};

export default AuthCallbackPage;
