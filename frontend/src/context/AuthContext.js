import React, { createContext, useState, useContext, useEffect } from 'react';
import authService from '../services/authService';
import { jwtDecode } from 'jwt-decode';

const AuthContext = createContext(null);

export const AuthProvider = ({ children }) => {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        const token = authService.getToken();
        if (token) {
            try {
                const decoded = jwtDecode(token);
                if (decoded.exp * 1000 > Date.now()) {
                    setUser({ email: decoded.email, id: decoded.uid });
                } else {
                    authService.logout();
                }
            } catch (error) {
                console.error("Invalid token:", error);
                authService.logout();
            }
        }
        setLoading(false);
    }, []);

    const login = (token) => {
        authService.saveToken(token);
        try {
            const decoded = jwtDecode(token);
            setUser({ email: decoded.email, id: decoded.uid });
        } catch (error) {
            console.error("Invalid token:", error);
        }
    };

    const logout = () => {
        authService.logout();
        setUser(null);
    };

    return (
        <AuthContext.Provider value={{ user, login, logout, loading }}>
            {children}
        </AuthContext.Provider>
    );
};

export const useAuth = () => {
    return useContext(AuthContext);
};
