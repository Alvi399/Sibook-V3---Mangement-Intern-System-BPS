import React, { useEffect, useState } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { CheckCircle, AlertCircle, X } from 'lucide-react';
import { usePage } from '@inertiajs/react';

type Toast = { id: number; type: 'success' | 'error'; message: string };
let toastId = 0;

// Global toast trigger (used by useToast hook from other components)
let addToastGlobal: ((type: 'success' | 'error', message: string) => void) | null = null;

export function useToast() {
    return {
        success: (msg: string) => addToastGlobal?.('success', msg),
        error:   (msg: string) => addToastGlobal?.('error', msg),
    };
}

export default function ToastContainer() {
    const { flash } = usePage<any>().props;
    const [toasts, setToasts] = useState<Toast[]>([]);

    const addToast = (type: 'success' | 'error', message: string) => {
        const id = ++toastId;
        setToasts(prev => [...prev, { id, type, message }]);
        setTimeout(() => removeToast(id), 3500);
    };

    const removeToast = (id: number) => {
        setToasts(prev => prev.filter(t => t.id !== id));
    };

    // Register global trigger
    useEffect(() => {
        addToastGlobal = addToast;
        return () => { addToastGlobal = null; };
    }, []);

    // Show flash messages from Inertia (server-side)
    useEffect(() => {
        if (flash?.success) addToast('success', flash.success);
        if (flash?.error)   addToast('error', flash.error);
    }, [flash?.success, flash?.error]);

    return (
        <div className="fixed top-6 right-6 z-[9999] flex flex-col gap-3 pointer-events-none" aria-live="polite">
            <AnimatePresence>
                {toasts.map(toast => (
                    <motion.div
                        key={toast.id}
                        initial={{ opacity: 0, x: 80, scale: 0.95 }}
                        animate={{ opacity: 1, x: 0, scale: 1 }}
                        exit={{ opacity: 0, x: 80, scale: 0.9 }}
                        transition={{ type: 'spring', stiffness: 400, damping: 30 }}
                        className={`pointer-events-auto flex items-start gap-3 px-5 py-4 border-[2.5px] border-ink shadow-[4px_4px_0_#2C1F14] font-mono text-sm font-bold min-w-[280px] max-w-[400px] ${
                            toast.type === 'success' 
                                ? 'bg-[#D4EDDA] text-ink' 
                                : 'bg-[#FDECEA] text-ink'
                        }`}
                    >
                        <div className="shrink-0 mt-0.5">
                            {toast.type === 'success' 
                                ? <CheckCircle size={18} className="text-[#2e7d32]" />
                                : <AlertCircle size={18} className="text-terra" />
                            }
                        </div>
                        <span className="flex-1 text-[11px] leading-relaxed">{toast.message}</span>
                        <button 
                            onClick={() => removeToast(toast.id)}
                            className="shrink-0 text-ink/40 hover:text-ink transition-colors mt-0.5"
                        >
                            <X size={14} />
                        </button>
                    </motion.div>
                ))}
            </AnimatePresence>
        </div>
    );
}
