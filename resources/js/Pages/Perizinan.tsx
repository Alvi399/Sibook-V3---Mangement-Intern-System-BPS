import React, { useRef, useState } from 'react';
import { motion } from 'motion/react';
import { FileUp, Info, Lock, ArrowRight, CheckCircle, AlertCircle, X, Eye } from 'lucide-react';
import { useForm, usePage, Link, router } from '@inertiajs/react';

export default function Perizinan() {
  const { izin, izinList, flash, errors: pageErrors, auth } = usePage<any>().props;
  const user = auth?.user;
  const urlParams = new URLSearchParams(window.location.search);
  const [startDate, setStartDate] = useState(urlParams.get('start_date') || '');
  const [endDate, setEndDate] = useState(urlParams.get('end_date') || '');

  const applyFilter = () => {
    router.get(route('perizinan.index'), { start_date: startDate, end_date: endDate }, { preserveState: true });
  };
  const fileInputRef = useRef<HTMLInputElement>(null);
  const [previewFile, setPreviewFile] = useState<string | null>(null);
  const [fileName, setFileName] = useState<string>('');

  // Weekend check for client-side immediate feedback
  const isWeekend = (dateStr: string): boolean => {
    if (!dateStr) return false;
    const day = new Date(dateStr + 'T00:00:00').getDay(); // 0 = Sun, 6 = Sat
    return day === 0 || day === 6;
  };

  const { data, setData, post, processing, errors, reset } = useForm({
    tanggal_izin: new Date().toISOString().split('T')[0],
    keterangan_izin: '',
    bukti: null as File | null,
  });

  const handleFile = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (file) {
      setData('bukti', file);
      setFileName(file.name);
      const reader = new FileReader();
      reader.onload = ev => setPreviewFile(ev.target?.result as string);
      reader.readAsDataURL(file);
    }
  };

  const submit = (e: React.FormEvent) => {
    e.preventDefault();
    const formData = new FormData();
    formData.append('tanggal_izin', data.tanggal_izin);
    formData.append('keterangan_izin', data.keterangan_izin);
    if (data.bukti) formData.append('bukti', data.bukti);
    
    post(route('perizinan.store'), {
      forceFormData: true,
      onSuccess: () => {
        reset();
        setFileName('');
        setPreviewFile(null);
      },
    });
  };

  return (
    <motion.div initial={{ opacity: 0 }} animate={{ opacity: 1 }} className="flex flex-col gap-10">
      <header className="flex flex-col md:flex-row justify-between items-start md:items-end border-b-[3px] border-ink pb-6 gap-6">
        <div>
          <span className="bg-sage px-3 py-1 border-[2.5px] border-ink text-[9px] font-bold uppercase tracking-widest inline-block mb-4">Workspace</span>
          <h1 className="text-3xl md:text-5xl font-instrument italic font-bold">Permohonan Izin</h1>
          <p className="font-mono text-xs font-bold text-ink/60 mt-4 leading-relaxed">Lengkapi formulir di bawah ini untuk mengajukan permohonan.</p>
        </div>
        <div className="text-[10px] font-bold text-steel font-mono uppercase tracking-widest pb-1">Doc. Ref. #PZN-2026</div>
      </header>

      {/* Flash messages */}
      {flash?.success && (
        <div className="flex items-center gap-3 bg-sage/10 border-2 border-sage text-ink px-5 py-4">
          <CheckCircle size={18} className="text-sage shrink-0" />
          <span className="font-mono text-[11px] font-bold">{flash.success}</span>
        </div>
      )}
      {flash?.error && (
        <div className="flex items-center gap-3 bg-terra/10 border-2 border-terra text-terra px-5 py-4">
          <AlertCircle size={18} className="shrink-0" />
          <span className="font-mono text-[11px] font-bold">{flash.error}</span>
        </div>
      )}
      {pageErrors?.error && (
        <div className="flex items-center gap-3 bg-terra/10 border-2 border-terra text-terra px-5 py-4">
          <AlertCircle size={18} className="shrink-0" />
          <span className="font-mono text-[11px] font-bold">{pageErrors.error}</span>
        </div>
      )}

      <section className="bg-card border-[3px] border-ink shadow-hard p-6 md:p-12 max-w-4xl mx-auto w-full">
        <form className="flex flex-col gap-10" onSubmit={submit} encType="multipart/form-data">
          <div className="grid grid-cols-1 gap-8">
            {/* Nama (readonly from auth) */}
            <div className="flex flex-col gap-3">
              <label className="font-mono text-[10px] font-bold uppercase tracking-widest text-ink/70">Nama Lengkap</label>
              <div className="relative">
                <input type="text" value={user?.name ?? ''} readOnly className="w-full bg-cream border-[2.5px] border-ink p-4 font-mono text-sm focus:outline-none" />
                <Lock size={16} className="absolute right-4 top-1/2 -translate-y-1/2 text-ink/30" />
              </div>
              <p className="text-[9px] font-mono font-bold text-steel italic">Terisi otomatis sesuai profil pengguna.</p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
              <div className="flex flex-col gap-3">
                <label className="font-mono text-[10px] font-bold uppercase tracking-widest text-ink/70">Tanggal Izin</label>
                <input type="date" value={data.tanggal_izin} onChange={e => setData('tanggal_izin', e.target.value)}
                  className={`w-full bg-cream border-[2.5px] p-4 font-mono text-sm focus:bg-white ${
                    isWeekend(data.tanggal_izin) ? 'border-terra' : 'border-ink'
                  }`} required />
                {isWeekend(data.tanggal_izin) && (
                  <span className="text-terra text-[10px] font-bold">⚠️ Hari Sabtu/Minggu bukan hari kerja. Pilih tanggal hari kerja (Senin–Jumat).</span>
                )}
                {errors.tanggal_izin && !isWeekend(data.tanggal_izin) && <span className="text-terra text-[10px] font-bold">{errors.tanggal_izin}</span>}
              </div>
              <div className="flex flex-col gap-3">
                <label className="font-mono text-[10px] font-bold uppercase tracking-widest text-ink/70">Keterangan Izin</label>
                <select value={data.keterangan_izin} onChange={e => setData('keterangan_izin', e.target.value)}
                  className="w-full bg-cream border-[2.5px] border-ink p-4 font-mono text-sm focus:bg-white appearance-none" required>
                  <option value="">Pilih jenis izin</option>
                  <option value="Sakit">Sakit</option>
                  <option value="Kegiatan Kampus">Kegiatan Kampus</option>
                  <option value="Urusan Keluarga">Urusan Keluarga</option>
                  <option value="Lainnya">Lainnya</option>
                </select>
                {errors.keterangan_izin && <span className="text-terra text-[10px] font-bold">{errors.keterangan_izin}</span>}
              </div>
            </div>

            {/* Upload Area — BUG7 FIX */}
            <div className="flex flex-col gap-3">
              <label className="font-mono text-[10px] font-bold uppercase tracking-widest text-ink/70">Bukti dalam bentuk foto/PDF</label>
              <div
                className="border-[2.5px] border-ink border-dashed p-6 md:p-12 bg-ink/5 flex flex-col items-center justify-center gap-4 text-center group cursor-pointer hover:bg-ink/[0.08] transition-colors"
                onClick={() => fileInputRef.current?.click()}
              >
                <input ref={fileInputRef} type="file" accept="image/jpeg,image/png,image/jpg,application/pdf" onChange={handleFile} className="hidden" />
                {previewFile ? (
                  <div className="flex flex-col items-center gap-3">
                    {previewFile.startsWith('data:image') && (
                      <img src={previewFile} alt="preview" className="max-h-32 border-2 border-ink shadow-hard-sm object-contain" />
                    )}
                    <span className="font-mono text-[11px] font-bold text-ink truncate max-w-xs">{fileName}</span>
                    <button type="button" onClick={e => { e.stopPropagation(); setPreviewFile(null); setFileName(''); setData('bukti', null); }}
                      className="text-terra text-[10px] font-bold flex items-center gap-1 hover:underline">
                      <X size={12} /> Hapus file
                    </button>
                  </div>
                ) : (
                  <>
                    <div className="w-12 h-12 bg-steel border-2 border-ink shadow-hard-sm flex items-center justify-center text-cream group-hover:-translate-y-1 transition-transform">
                      <FileUp size={24} />
                    </div>
                    <div>
                      <p className="font-bold text-sm">Klik untuk memilih file</p>
                      <p className="text-[10px] text-ink/40 font-bold uppercase mt-1 tracking-widest">Format: JPG, PNG, PDF (Max. 2MB)</p>
                    </div>
                  </>
                )}
              </div>
              {errors.bukti && <span className="text-terra text-[10px] font-bold">{errors.bukti as string}</span>}
            </div>
          </div>

          <div className="pt-8 border-t-[3px] border-ink flex justify-end">
            <button type="submit" disabled={processing || isWeekend(data.tanggal_izin)}
              className="btn-primary flex items-center gap-3 px-10 py-4 group disabled:opacity-60 disabled:cursor-not-allowed">
              {processing ? <><span className="animate-spin border-2 border-white border-t-transparent rounded-full w-4 h-4"></span> Mengirim...</> : <>Kirim Permohonan <ArrowRight size={18} /></>}
            </button>
          </div>
        </form>
      </section>

      {/* Riwayat Perizinan — real data */}
      <section className="flex flex-col gap-6 mt-4">
        <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b-[3px] border-ink pb-4">
            <h3 className="font-instrument text-3xl md:text-4xl italic font-bold text-ink inline-block">Riwayat Perizinan</h3>
            <div className="flex items-center gap-2 w-full md:w-auto overflow-x-auto pb-1">
                <input type="date" value={startDate} onChange={e => setStartDate(e.target.value)} className="bg-white border-[2.5px] border-ink p-2 font-mono text-xs w-full md:w-auto" />
                <span className="font-bold text-ink">-</span>
                <input type="date" value={endDate} onChange={e => setEndDate(e.target.value)} className="bg-white border-[2.5px] border-ink p-2 font-mono text-xs w-full md:w-auto" />
                <button onClick={applyFilter} className="bg-ink text-white font-mono text-xs font-bold uppercase tracking-widest px-4 py-2 hover:bg-ink/80 transition-colors whitespace-nowrap border-[2.5px] border-ink">Filter</button>
            </div>
        </div>
        <div className="border-[3px] border-ink bg-card shadow-hard overflow-x-auto overflow-y-auto max-h-[400px]">
          <table className="w-full text-left font-mono border-collapse min-w-[600px] relative">
            <thead className="sticky top-0 z-10">
              <tr className="bg-ink text-cream">
                <th className="p-4 md:p-5 font-bold uppercase text-[10px] tracking-widest border-r-2 border-cream/20">Tanggal</th>
                <th className="p-4 md:p-5 font-bold uppercase text-[10px] tracking-widest border-r-2 border-cream/20">Keterangan</th>
                <th className="p-4 md:p-5 font-bold uppercase text-[10px] tracking-widest">Bukti</th>
              </tr>
            </thead>
            <tbody className="text-xs font-bold divide-y divide-ink/10">
              {(izinList ?? []).length === 0 && (
                <tr>
                    <td colSpan={3} className="p-6 text-center font-normal text-ink/50 bg-white">Tidak ada data pada rentang tanggal yang dipilih.</td>
                </tr>
              )}
              {(izinList ?? []).map((item: any, i: number) => (
                <tr key={i} className={i % 2 === 0 ? 'bg-white' : 'bg-ink/5'}>
                  <td className="p-4 md:p-5 border-r-2 border-ink/10">{item.tanggal_izin}</td>
                  <td className="p-4 md:p-5 border-r-2 border-ink/10">{item.keterangan_izin}</td>
                  <td className="p-4 md:p-5">
                    {item.bukti ? (
                      <a href={`/storage/${item.bukti}`} target="_blank" rel="noopener noreferrer" className="flex items-center gap-2 text-terra hover:underline underline-offset-4 decoration-2">
                        <Eye size={14} /> Lihat Berkas
                      </a>
                    ) : (
                      <span className="text-ink/40 italic text-xs flex items-center gap-1"><Info size={12}/> Tidak ada</span>
                    )}
                  </td>
                </tr>
              ))}
              {(!izinList || izinList.length === 0) && (
                <tr><td colSpan={3} className="p-8 text-center text-ink/40 font-mono text-xs">Belum ada riwayat perizinan.</td></tr>
              )}
            </tbody>
          </table>
        </div>
      </section>
    </motion.div>
  );
}
