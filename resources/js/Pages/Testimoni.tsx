import { useState } from 'react';
import { useForm, usePage } from '@inertiajs/react';
import { motion } from 'motion/react';
import { MessageSquareHeart, Star, Lock } from 'lucide-react';

export default function Testimoni() {
    const { testimoni, isLocked, lockReason, flash, errors: pageErrors } = usePage<any>().props;

    const { data, setData, post, processing, errors } = useForm({
        konten: testimoni?.konten || '',
        rating: testimoni?.rating || 5,
    });

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        if (isLocked) return;
        post(route('testimoni.store'));
    };

    return (
        <motion.div 
            initial={{ opacity: 0, y: 10 }}
            animate={{ opacity: 1, y: 0 }}
            className="max-w-4xl mx-auto flex flex-col gap-8"
        >
            {flash?.success && (
                <div className="bg-sage/10 border-2 border-sage text-sage px-6 py-4 rounded text-sm font-bold tracking-widest font-mono shadow-hard-sm">
                    {flash.success}
                </div>
            )}
            {flash?.error && (
                <div className="bg-terra/10 border-2 border-terra text-terra px-6 py-4 rounded text-sm font-bold tracking-widest font-mono shadow-hard-sm">
                    {flash.error}
                </div>
            )}
            {pageErrors?.error && (
                <div className="bg-terra/10 border-2 border-terra text-terra px-6 py-4 rounded text-sm font-bold tracking-widest font-mono shadow-hard-sm">
                    {pageErrors.error}
                </div>
            )}
            
            <div className="bg-card border-[3px] border-ink rounded shadow-hard overflow-hidden">
                <div className="flex justify-between items-center px-6 md:px-8 py-5 bg-ink border-b-[3px] border-ink">
                    <h3 className="font-mono text-[11px] font-bold tracking-widest uppercase text-cream flex items-center gap-3">
                        <MessageSquareHeart size={18} className="text-terra" />
                        Testimoni Magang
                    </h3>
                    {isLocked && (
                        <span className="flex items-center gap-2 font-mono text-[10px] font-bold uppercase tracking-widest text-[#F4A261]">
                            <Lock size={14} /> Terkunci
                        </span>
                    )}
                </div>

                <div className="p-6 md:p-8">
                    {isLocked && (
                        <div className="mb-8 p-4 bg-[#F4A261]/10 border-2 border-[#D27E3B] rounded flex items-start gap-4">
                            <span className="bg-[#D27E3B] text-white p-2 rounded shrink-0">
                                <Lock size={16} />
                            </span>
                            <div className="text-sm font-mono font-bold text-ink/80 leading-relaxed">
                                {lockReason || 'Form testimoni ini belum dapat diisi. Anda dapat mengisinya minimal H-7 sebelum selesai magang dengan tingkat kehadiran di atas 80%.'}
                            </div>
                        </div>
                    )}

                    {!isLocked && testimoni && (
                        <div className="mb-8 p-4 bg-sage/10 border-2 border-sage rounded flex items-start gap-4 shadow-hard-sm">
                            <span className="bg-sage text-ink p-2 rounded shrink-0 shadow-hard-sm">
                                <MessageSquareHeart size={16} />
                            </span>
                            <div className="text-sm font-mono font-bold text-ink/80 leading-relaxed">
                                Anda sudah mengirimkan testimoni sebelumnya! Anda sudah tidak dapat mengirim testimoni yang berbeda, namun <span className="text-sage">Anda dapat mengedit/memperbaruinya</span> melalui form di bawah ini jika diperlukan.
                            </div>
                        </div>
                    )}

                    <form onSubmit={submit} className="flex flex-col gap-6">
                        {/* Rating */}
                        <div className="flex flex-col gap-3">
                            <label className="font-mono text-[10px] sm:text-[11px] font-bold uppercase tracking-widest text-ink/70">
                                Beri Rating Pengalaman Magang Anda
                            </label>
                            <div className="flex items-center gap-2">
                                {[1, 2, 3, 4, 5].map((star) => (
                                    <button
                                        type="button"
                                        key={star}
                                        disabled={isLocked}
                                        onClick={() => setData('rating', star)}
                                        className={`transition-all ${isLocked ? 'cursor-not-allowed opacity-50' : 'cursor-pointer hover:scale-110 active:scale-95'}`}
                                    >
                                        <Star 
                                            size={32} 
                                            className={`${data.rating >= star ? 'fill-terra text-terra' : 'fill-transparent text-ink/20'} transition-colors`}
                                            strokeWidth={2}
                                        />
                                    </button>
                                ))}
                            </div>
                            {errors.rating && <p className="text-terra text-sm mt-1 font-mono font-bold">{errors.rating}</p>}
                        </div>

                        {/* Konten */}
                        <div className="flex flex-col gap-2">
                            <label htmlFor="konten" className="font-mono text-[10px] sm:text-[11px] font-bold uppercase tracking-widest text-ink/70">
                                Ceritakan Pengalaman Anda (Ulasan / Pesan & Kesan)
                            </label>
                            <textarea
                                id="konten"
                                value={data.konten}
                                onChange={(e) => setData('konten', e.target.value)}
                                disabled={isLocked}
                                placeholder="Tuliskan pengalaman magang Anda selama berada di BPS Kota Surabaya..."
                                className={`w-full bg-cream border-[3px] ${errors.konten ? 'border-terra' : 'border-ink'} p-4 rounded font-mono text-sm resize-y outline-none transition-all shadow-hard-sm focus:-translate-y-0.5 focus:shadow-hard min-h-[160px] ${isLocked ? 'opacity-60 cursor-not-allowed' : ''}`}
                            />
                            {errors.konten && <p className="text-terra text-sm mt-1 font-mono font-bold">{errors.konten}</p>}
                        </div>

                        <div className="pt-4 border-t-[3px] border-ink/10 flex justify-end">
                            <button
                                type="submit"
                                disabled={isLocked || processing}
                                className={`flex items-center gap-3 px-6 py-3 border-[3px] border-ink rounded font-mono text-[11px] sm:text-xs font-bold uppercase tracking-widest transition-all ${
                                    isLocked 
                                        ? 'bg-ink/10 text-ink/40 cursor-not-allowed' 
                                        : 'bg-sage text-ink hover:-translate-y-1 hover:-translate-x-1 hover:shadow-hard active:translate-y-0 active:translate-x-0 active:shadow-none'
                                }`}
                            >
                                {processing ? 'Menyimpan...' : (testimoni ? 'Perbarui Testimoni' : 'Kirim Testimoni')}
                                {!processing && !isLocked && <MessageSquareHeart size={16} />}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </motion.div>
    );
}
