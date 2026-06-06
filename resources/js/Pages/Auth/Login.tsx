import React from 'react';
import { Link, Head, useForm } from '@inertiajs/react';
import { motion } from 'motion/react';
import { User, Lock, ArrowRight, Eye, EyeOff, AlertCircle, CheckCircle, ArrowLeft } from 'lucide-react';
import { usePage } from '@inertiajs/react';

export default function Login() {
    const [showPassword, setShowPassword] = React.useState(false);
    const { flash, errors: pageErrors } = usePage<any>().props;

    const { data, setData, post, processing, errors } = useForm({
        username: '',
        password: '',
    });

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        post(route('login.post'));
    };

    return (
        <div className="bg-cream min-h-screen flex flex-col justify-center items-center p-6 font-mono selection:bg-terra selection:text-cream relative overflow-hidden">
            <Head title="Masuk ke Akun Anda" />
            
            <div className="absolute top-10 left-10 w-32 h-32 border-[3px] border-ink opacity-5 rotate-12 pointer-events-none"></div>
            <div className="absolute bottom-20 right-10 w-48 h-48 border-[3px] border-ink opacity-5 -rotate-12 pointer-events-none"></div>

            <motion.div 
                initial={{ opacity: 0, y: 20 }}
                animate={{ opacity: 1, y: 0 }}
                className="w-full max-w-md"
            >
                <div className="flex justify-between items-end mb-10 w-full">
                    <Link href="/" className="font-instrument italic text-4xl font-bold text-ink hover:text-terra transition-colors leading-none">
                        Si<span className="not-italic">book</span>
                    </Link>
                    <Link href="/" className="flex items-center gap-2 group px-4 py-2 border-[2.5px] border-ink bg-white shadow-hard-sm hover:translate-y-0.5 hover:shadow-none active:translate-y-1 active:shadow-none transition-all">
                        <ArrowLeft size={16} className="text-ink transition-transform group-hover:-translate-x-1" />
                        <span className="font-mono text-[10px] font-bold uppercase tracking-widest text-ink">Kembali</span>
                    </Link>
                </div>

                {/* Flash messages */}
                {flash?.success && (
                    <motion.div initial={{ opacity: 0, y: -10 }} animate={{ opacity: 1, y: 0 }}
                        className="mb-6 flex items-center gap-3 bg-sage/10 border-2 border-sage text-ink px-5 py-4">
                        <CheckCircle size={18} className="text-sage shrink-0" />
                        <span className="font-mono text-[11px] font-bold">{flash.success}</span>
                    </motion.div>
                )}
                {flash?.error && (
                    <div className="bg-ink text-cream border-[3px] border-ink px-4 py-3 shadow-hard-sm flex items-center gap-3 mb-6">
                        <AlertCircle size={18} className="shrink-0" />
                        <span className="font-mono text-[11px] font-bold">{flash.error}</span>
                    </div>
                )}
                {pageErrors?.error && (
                    <div className="bg-ink text-cream border-[3px] border-ink px-4 py-3 shadow-hard-sm flex items-center gap-3 mb-6">
                        <AlertCircle size={18} className="shrink-0" />
                        <span className="font-mono text-[11px] font-bold">{pageErrors.error}</span>
                    </div>
                )}

                <div className="bg-white border-[3px] border-ink p-8 shadow-hard relative">
                    <div className="absolute -top-1 -left-1 w-4 h-4 bg-terra border-r-[3px] border-b-[3px] border-ink"></div>
                    
                    <div className="mb-10 text-center">
                        <h2 className="font-instrument text-4xl italic font-bold mb-2">Masuk ke Akun Anda</h2>
                        <p className="text-[10px] tracking-widest uppercase font-bold text-ink/40">Silakan masuk untuk melanjutkan</p>
                    </div>

                    <form className="flex flex-col gap-6" onSubmit={submit}>
                        <div className="flex flex-col gap-2">
                            <label className="text-[10px] uppercase font-bold tracking-widest text-ink/70">Username</label>
                            <div className="relative group">
                                <div className="absolute left-4 top-1/2 -translate-y-1/2 text-ink/30 group-focus-within:text-terra transition-colors">
                                    <User size={18} />
                                </div>
                                <input 
                                    type="text" name="username" value={data.username}
                                    onChange={e => setData('username', e.target.value)}
                                    placeholder="username anda"
                                    className="w-full bg-cream border-[2.5px] border-ink p-4 pl-12 font-mono text-sm focus:outline-none focus:bg-white focus:shadow-[4px_4px_0_#2C1F14] transition-all placeholder:text-ink/20"
                                    required
                                />
                            </div>
                            {errors.username && <span className="text-terra text-[10px] font-bold">{errors.username}</span>}
                        </div>

                        <div className="flex flex-col gap-2">
                            <label className="text-[10px] uppercase font-bold tracking-widest text-ink/70">Password</label>
                            <div className="relative group">
                                <div className="absolute left-4 top-1/2 -translate-y-1/2 text-ink/30 group-focus-within:text-terra transition-colors">
                                    <Lock size={18} />
                                </div>
                                <input 
                                    type={showPassword ? "text" : "password"} name="password" value={data.password}
                                    onChange={e => setData('password', e.target.value)}
                                    placeholder="••••••••••"
                                    className="w-full bg-cream border-[2.5px] border-ink p-4 pl-12 pr-12 font-mono text-sm focus:outline-none focus:bg-white focus:shadow-[4px_4px_0_#2C1F14] transition-all placeholder:text-ink/20"
                                    required
                                />
                                <button type="button" onClick={() => setShowPassword(!showPassword)}
                                    className="absolute right-4 top-1/2 -translate-y-1/2 text-ink/40 hover:text-ink transition-colors">
                                    {showPassword ? <EyeOff size={18} /> : <Eye size={18} />}
                                </button>
                            </div>
                            {errors.password && <span className="text-terra text-[10px] font-bold">{errors.password}</span>}
                        </div>

                        <button type="submit" disabled={processing}
                            className="bg-terra text-white border-[3px] border-ink py-4 font-bold uppercase tracking-widest text-sm shadow-hard-sm hover:shadow-hard hover:-translate-y-1 active:translate-y-0.5 active:shadow-none transition-all flex items-center justify-center gap-3 mt-2 disabled:opacity-60 disabled:cursor-not-allowed">
                            {processing ? (
                                <><span className="animate-spin border-2 border-white border-t-transparent rounded-full w-4 h-4"></span> Memproses...</>
                            ) : (
                                <>Masuk <ArrowRight size={20} /></>
                            )}
                        </button>
                    </form>

                    <div className="mt-10 pt-6 border-t-[2.5px] border-ink/10 text-center">
                        <p className="text-[11px] font-bold text-ink/50 uppercase tracking-wider">
                            Belum punya akun?{' '}
                            <Link href="/register" className="text-terra hover:underline decoration-2 underline-offset-4">Daftar</Link>
                        </p>
                    </div>
                </div>

                <div className="mt-10 flex justify-center gap-4 text-[9px] font-bold uppercase tracking-[0.3em] text-ink/30">
                    <span>Sibook V3</span>
                    <span className="opacity-50">•</span>
                    <span>BPS Surabaya 2026</span>
                </div>
            </motion.div>
        </div>
    );
}
