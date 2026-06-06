import React, { useState } from 'react';
import { Link, Head, useForm } from '@inertiajs/react';
import { motion } from 'motion/react';
import { User, Mail, Lock, ArrowRight, Phone, Calendar, Building2, Eye, EyeOff, ArrowLeft, ChevronDown } from 'lucide-react';

const PARTNER_UNIVERSITIES = [
    "Universitas Brawijaya",
    "Institut Teknologi Sepuluh Nopember",
    "Universitas Airlangga",
    "Universitas Negeri Surabaya",
    "Universitas 17 Agustus 1945",
    "Politeknik Statistika STIS",
    "Politeknik Negeri Jember",
    "UPN \"Veteran\" Jawa Timur",
    "Universitas Telkom",
    "UIN Sunan Ampel Surabaya",
    "Universitas Bhayangkara Surabaya",
    "Universitas Jember",
    "Universitas Muhammadiyah Malang",
    "Universitas Muhammadiyah Surabaya",
    "Universitas Muhammadiyah Jember",
    "Universitas Muhammadiyah Sidoarjo",
    "Universitas Muhammadiyah Gresik",
    "Universitas Islam Malang",
    "Universitas Islam Negeri Maulana Malik Ibrahim",
    "Universitas Negeri Malang",
    "Universitas Wijaya Kusuma Surabaya",
    "Universitas Ciputra",
    "Universitas Kristen Petra",
    "Universitas Katolik Widya Mandala",
    "Politeknik Negeri Malang",
    "Politeknik Elektronika Negeri Surabaya",
    "Lainnya"
];

export default function Register() {
    const [showPassword, setShowPassword] = useState(false);
    const { data, setData, post, processing, errors } = useForm({
        name: '', email: '', username: '', no_whatsapp: '',
        asal_universitas: '', tanggal_lahir: '', jenis_kelamin: 'Laki-laki',
        tanggal_masuk: '', tanggal_keluar: '',
        password: '', password_confirmation: '',
    });

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        post(route('register.post'));
    };

    const inputClass = "w-full bg-cream border-[2.5px] border-ink p-4 pl-12 font-mono text-sm focus:outline-none focus:bg-white focus:shadow-[4px_4px_0_#2C1F14] transition-all placeholder:text-ink/30";

    return (
        <div className="bg-cream min-h-screen flex flex-col justify-center items-center p-6 font-mono selection:bg-terra selection:text-cream relative overflow-hidden py-20">
            <Head title="Buat Akun Baru" />
            
            <div className="absolute top-20 right-10 w-32 h-32 border-[3px] border-ink opacity-5 rotate-45 pointer-events-none"></div>
            <div className="absolute bottom-10 left-10 w-48 h-48 border-[3px] border-ink opacity-5 -rotate-12 pointer-events-none"></div>

            <motion.div initial={{ opacity: 0, scale: 0.95 }} animate={{ opacity: 1, scale: 1 }} className="w-full max-w-2xl">
                <div className="flex justify-center mb-10 border-b-[3px] border-ink pb-6 relative">
                    <Link href="/" className="font-instrument italic text-5xl font-bold text-ink hover:text-terra transition-colors absolute left-0 top-0">
                        Si<span className="not-italic">book</span>
                    </Link>
                    <Link href="/" className="absolute right-0 top-1 flex items-center gap-2 group px-4 py-2 border-[2.5px] border-ink bg-white shadow-hard-sm hover:translate-y-0.5 hover:shadow-none active:translate-y-1 active:shadow-none transition-all">
                        <ArrowLeft size={16} className="text-ink transition-transform group-hover:-translate-x-1" />
                        <span className="font-mono text-[10px] font-bold uppercase tracking-widest text-ink hidden sm:block">Kembali</span>
                    </Link>
                </div>

                <div className="bg-white border-[3px] border-ink p-8 md:p-10 shadow-hard relative">
                    <div className="mb-10 text-center">
                        <h2 className="font-instrument text-4xl italic font-bold mb-2">Daftar Akun Anda</h2>
                        <p className="text-[10px] tracking-widest uppercase font-bold text-ink/40">Buat akun untuk memulai sibook</p>
                    </div>

                    <form className="flex flex-col gap-6" onSubmit={submit}>
                        {/* Nama */}
                        <div className="flex flex-col gap-2">
                            <label className="text-[10px] uppercase font-bold tracking-widest text-ink/70">Nama Lengkap</label>
                            <div className="relative group">
                                <div className="absolute left-4 top-1/2 -translate-y-1/2 text-ink/30 group-focus-within:text-terra transition-colors"><User size={18} /></div>
                                <input type="text" value={data.name} onChange={e => setData('name', e.target.value)} placeholder="Nama lengkap Anda" className={inputClass} required />
                            </div>
                            {errors.name && <span className="text-terra text-[10px] font-bold">{errors.name}</span>}
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div className="flex flex-col gap-2">
                                <label className="text-[10px] uppercase font-bold tracking-widest text-ink/70">Email</label>
                                <div className="relative group">
                                    <div className="absolute left-4 top-1/2 -translate-y-1/2 text-ink/30 group-focus-within:text-terra transition-colors"><Mail size={18} /></div>
                                    <input type="email" value={data.email} onChange={e => setData('email', e.target.value)} placeholder="email@anda.com" className={inputClass} required />
                                </div>
                                {errors.email && <span className="text-terra text-[10px] font-bold">{errors.email}</span>}
                            </div>
                            <div className="flex flex-col gap-2">
                                <label className="text-[10px] uppercase font-bold tracking-widest text-ink/70">Username</label>
                                <div className="relative group">
                                    <div className="absolute left-4 top-1/2 -translate-y-1/2 text-ink/30 font-bold text-xs px-1">@</div>
                                    <input type="text" value={data.username} onChange={e => setData('username', e.target.value)} placeholder="username_unik" className={inputClass} required />
                                </div>
                                {errors.username && <span className="text-terra text-[10px] font-bold">{errors.username}</span>}
                            </div>
                        </div>

                        <div className="flex flex-col gap-2">
                            <label className="text-[10px] uppercase font-bold tracking-widest text-ink/70">No Whatsapp</label>
                            <div className="relative group">
                                <div className="absolute left-4 top-1/2 -translate-y-1/2 text-ink/30 group-focus-within:text-terra transition-colors"><Phone size={18} /></div>
                                <input type="text" value={data.no_whatsapp} onChange={e => setData('no_whatsapp', e.target.value)} placeholder="08xxxxxxxxxx" className={inputClass} required />
                            </div>
                            {errors.no_whatsapp && <span className="text-terra text-[10px] font-bold">{errors.no_whatsapp}</span>}
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div className="flex flex-col gap-2">
                                <label className="text-[10px] uppercase font-bold tracking-widest text-ink/70">Asal Universitas</label>
                                <div className="relative group">
                                    <div className="absolute left-4 top-1/2 -translate-y-1/2 text-ink/30 group-focus-within:text-terra transition-colors"><Building2 size={18} /></div>
                                    <select 
                                        value={data.asal_universitas} 
                                        onChange={e => setData('asal_universitas', e.target.value)} 
                                        className={`${inputClass} appearance-none cursor-pointer`} 
                                        required
                                    >
                                        <option value="" disabled>Pilih Universitas</option>
                                        {PARTNER_UNIVERSITIES.map(univ => (
                                            <option key={univ} value={univ} className="text-ink">{univ}</option>
                                        ))}
                                    </select>
                                    <div className="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-ink/40">
                                        <ChevronDown size={18} />
                                    </div>
                                </div>
                                {errors.asal_universitas && <span className="text-terra text-[10px] font-bold">{errors.asal_universitas}</span>}
                            </div>
                            <div className="flex flex-col gap-2">
                                <label className="text-[10px] uppercase font-bold tracking-widest text-ink/70">Tanggal Lahir</label>
                                <div className="relative group">
                                    <div className="absolute left-4 top-1/2 -translate-y-1/2 text-ink/30 pointer-events-none"><Calendar size={18} /></div>
                                    <input type="date" value={data.tanggal_lahir} onChange={e => setData('tanggal_lahir', e.target.value)} className={inputClass} required />
                                </div>
                                {errors.tanggal_lahir && <span className="text-terra text-[10px] font-bold">{errors.tanggal_lahir}</span>}
                            </div>
                        </div>

                        <div className="flex flex-col gap-3">
                            <label className="text-[10px] uppercase font-bold tracking-widest text-ink/70">Jenis Kelamin</label>
                            <div className="flex items-center gap-6">
                                {['Laki-laki', 'Perempuan'].map(j => (
                                    <label key={j} className="flex items-center gap-2 cursor-pointer font-bold text-sm text-ink/70 hover:text-ink transition-colors">
                                        <input type="radio" name="jenis_kelamin" value={j} checked={data.jenis_kelamin === j} onChange={() => setData('jenis_kelamin', j)} className="w-4 h-4 accent-terra" />
                                        {j}
                                    </label>
                                ))}
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div className="flex flex-col gap-2">
                                <label className="text-[10px] uppercase font-bold tracking-widest text-ink/70">Tanggal Masuk</label>
                                <div className="relative group">
                                    <div className="absolute left-4 top-1/2 -translate-y-1/2 text-ink/30 pointer-events-none"><Calendar size={18} /></div>
                                    <input type="date" value={data.tanggal_masuk} onChange={e => setData('tanggal_masuk', e.target.value)} className={inputClass} required />
                                </div>
                                {errors.tanggal_masuk && <span className="text-terra text-[10px] font-bold">{errors.tanggal_masuk}</span>}
                            </div>
                            <div className="flex flex-col gap-2">
                                <label className="text-[10px] uppercase font-bold tracking-widest text-ink/70">Tanggal Keluar</label>
                                <div className="relative group">
                                    <div className="absolute left-4 top-1/2 -translate-y-1/2 text-ink/30 pointer-events-none"><Calendar size={18} /></div>
                                    <input type="date" value={data.tanggal_keluar} onChange={e => setData('tanggal_keluar', e.target.value)} className={inputClass} required />
                                </div>
                                {errors.tanggal_keluar && <span className="text-terra text-[10px] font-bold">{errors.tanggal_keluar}</span>}
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div className="flex flex-col gap-2">
                                <label className="text-[10px] uppercase font-bold tracking-widest text-ink/70">Password <span className="lowercase font-normal">(Min. 5 karakter)</span></label>
                                <div className="relative group">
                                    <div className="absolute left-4 top-1/2 -translate-y-1/2 text-ink/30 group-focus-within:text-terra transition-colors"><Lock size={18} /></div>
                                    <input type={showPassword ? "text" : "password"} value={data.password} onChange={e => setData('password', e.target.value)} placeholder="••••••••••" className={inputClass} required />
                                    <button type="button" onClick={() => setShowPassword(!showPassword)} className="absolute right-4 top-1/2 -translate-y-1/2 text-ink/40 hover:text-ink">
                                        {showPassword ? <EyeOff size={18} /> : <Eye size={18} />}
                                    </button>
                                </div>
                                {errors.password && <span className="text-terra text-[10px] font-bold">{errors.password}</span>}
                            </div>
                            <div className="flex flex-col gap-2">
                                <label className="text-[10px] uppercase font-bold tracking-widest text-ink/70">Konfirmasi Password</label>
                                <div className="relative group">
                                    <div className="absolute left-4 top-1/2 -translate-y-1/2 text-ink/30 group-focus-within:text-terra transition-colors"><Lock size={18} /></div>
                                    <input type="password" value={data.password_confirmation} onChange={e => setData('password_confirmation', e.target.value)} placeholder="••••••••••" className={inputClass} required />
                                </div>
                            </div>
                        </div>

                        <button type="submit" disabled={processing}
                            className="bg-terra text-white border-[3px] border-ink py-4 font-bold uppercase tracking-widest text-sm shadow-hard-sm hover:shadow-hard hover:-translate-y-1 active:translate-y-0.5 active:shadow-none transition-all flex items-center justify-center gap-3 mt-4 disabled:opacity-60">
                            {processing ? <><span className="animate-spin border-2 border-white border-t-transparent rounded-full w-4 h-4"></span> Mendaftarkan...</> : <>Daftar <ArrowRight size={18} /></>}
                        </button>
                    </form>

                    <div className="mt-8 pt-6 border-t-[2.5px] border-ink/10 text-center">
                        <p className="text-[11px] font-bold text-ink/50 uppercase tracking-wider">
                            Sudah punya akun?{' '}
                            <Link href="/login" className="text-terra hover:underline decoration-2 underline-offset-4">Masuk</Link>
                        </p>
                    </div>
                </div>

                <div className="mt-8 flex justify-center gap-4 text-[9px] font-bold uppercase tracking-[0.3em] text-ink/30">
                    <span>Sibook V3</span><span className="opacity-50">•</span><span>BPS Surabaya 2026</span>
                </div>
            </motion.div>
        </div>
    );
}
