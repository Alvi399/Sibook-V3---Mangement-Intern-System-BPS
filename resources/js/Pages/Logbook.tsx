import React, { useState } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { Plus, X, Check, GitBranch, Link2, AlertCircle, CheckCircle, BookOpen, Clock } from 'lucide-react';
import { usePage, useForm, router } from '@inertiajs/react';

const GSBPM_OPTIONS = [
  'Specify Needs', 'Design', 'Build', 'Collect',
  'Process', 'Analyse', 'Disseminate', 'Evaluate',
];

const TIM_OPTIONS = ['Distribusi', 'ZI', 'PSS', 'POTIK', 'Produksi', 'Sosial', 'TU', 'Neraca', 'Humas', 'IPDS', 'Umum', 'UKK'];

export default function Logbook() {
  const { logbooks, flash, errors: pageErrors } = usePage<any>().props;
  const urlParams = new URLSearchParams(window.location.search);
  const [startDate, setStartDate]         = useState(urlParams.get('start_date') || '');
  const [endDate, setEndDate]             = useState(urlParams.get('end_date') || '');
  const [isModalOpen, setIsModalOpen]     = useState(false);
  const [mode, setMode]                   = useState<'baru' | 'lanjutkan' | 'edit'>('baru');
  const [editId, setEditId]               = useState<number | null>(null);
  const [toastMsg, setToastMsg]           = useState<string | null>(null);
  const [frontendError, setFrontendError] = useState<string | null>(null);

  const today = new Date().toISOString().split('T')[0];

  const { data, setData, post, put, processing, errors, reset } = useForm({
    jenis_kegiatan:     '',
    tanggal_pengerjaan: new Date().toISOString().split('T')[0],
    jam_mulai:          '',
    jam_selesai:        '',
    deskripsi_kegiatan: '',
    link_bukti_dukung:  '',
    gsbpm:              '',
    is_selesai:         false,
    parent_logbook_id:  '',
  });

  const unfinishedLogbooks = (logbooks ?? []).filter((lb: any) => !lb.is_selesai);
  const selectedParent = unfinishedLogbooks.find(
    (lb: any) => lb.id.toString() === data.parent_logbook_id.toString()
  );

  const latestSiblingDate: string | undefined = selectedParent
    ? (() => {
        const dates: string[] = (selectedParent.subtasks ?? []).map((s: any) => s.tanggal_pengerjaan as string);
        dates.push(selectedParent.tanggal_pengerjaan as string);
        return dates.sort().reverse()[0];
      })()
    : undefined;

  const minDate = mode === 'lanjutkan' ? latestSiblingDate : undefined;

  const continuationError = (): string | null => {
    if (mode !== 'lanjutkan') return null;
    if (!selectedParent) return null;
    if (selectedParent.is_selesai) return 'Logbook induk sudah Selesai dan tidak dapat dilanjutkan.';
    if (!data.tanggal_pengerjaan) return null;
    if (data.tanggal_pengerjaan > today) return 'Tanggal tidak boleh melebihi hari ini.';
    if (data.tanggal_pengerjaan <= selectedParent.tanggal_pengerjaan)
      return `Tanggal harus setelah tanggal induk (${selectedParent.tanggal_pengerjaan}).`;
    if (latestSiblingDate && data.tanggal_pengerjaan <= latestSiblingDate)
      return `Tanggal harus setelah lanjutan terakhir (${latestSiblingDate}).`;
    const isDuplicate = (selectedParent.subtasks ?? []).some(
      (s: any) => s.tanggal_pengerjaan === data.tanggal_pengerjaan
    );
    if (isDuplicate) return 'Sudah ada logbook lanjutan pada tanggal ini. Pilih tanggal yang berbeda.';
    return null;
  };

  const activeContinuationError = continuationError();

  const applyFilter = () => {
    router.get(route('logbook.index'), { start_date: startDate, end_date: endDate }, { preserveState: true });
  };

  const submitForm = (e: React.FormEvent) => {
    e.preventDefault();
    setFrontendError(null);

    if (mode === 'lanjutkan' && activeContinuationError) {
      setFrontendError(activeContinuationError);
      return;
    }

    if (mode === 'baru' && data.tanggal_pengerjaan > today) {
      setFrontendError('Tanggal logbook tidak boleh melebihi hari ini.');
      return;
    }

    const handleSuccess = () => {
      setIsModalOpen(false);
      setFrontendError(null);
      setEditId(null);
      reset();
      setToastMsg(mode === 'edit' ? 'Logbook berhasil diperbarui.' : 'Logbook berhasil disimpan.');
      router.reload({ only: ['logbooks'] });
      setTimeout(() => setToastMsg(null), 3500);
    };

    if (mode === 'edit' && editId) {
      put(route('logbook.update', editId), { onSuccess: handleSuccess });
    } else {
      post(route('logbook.store'), { onSuccess: handleSuccess });
    }
  };

  const openModal = (m: 'baru' | 'lanjutkan' | 'edit', lbData: any = null) => {
    setMode(m);
    setFrontendError(null);
    if (m === 'edit' && lbData) {
      setEditId(lbData.id);
      setData({
        jenis_kegiatan:     lbData.jenis_kegiatan     ?? '',
        tanggal_pengerjaan: lbData.tanggal_pengerjaan ?? '',
        jam_mulai:          lbData.jam_mulai ? lbData.jam_mulai.substring(0, 5) : '',
        jam_selesai:        lbData.jam_selesai ? lbData.jam_selesai.substring(0, 5) : '',
        deskripsi_kegiatan: lbData.deskripsi_kegiatan ?? '',
        link_bukti_dukung:  lbData.link_bukti_dukung  ?? '',
        gsbpm:              lbData.gsbpm              ?? '',
        is_selesai:         !!lbData.is_selesai,
        parent_logbook_id:  String(lbData.parent_logbook_id ?? ''),
      });
    } else {
      setEditId(null);
      reset();
      setData('tanggal_pengerjaan', today);
    }
    setIsModalOpen(true);
  };

  const handleDelete = (id: number) => {
    if (window.confirm('Apakah Anda yakin ingin menghapus logbook ini? Tindakan ini tidak dapat dibatalkan.')) {
      router.post(route('logbook.destroy', id), {}, {
        onSuccess: () => {
          setToastMsg('Logbook berhasil dihapus.');
          setTimeout(() => setToastMsg(null), 3500);
        }
      });
    }
  };

  const inputClass = "w-full bg-cream border-[2.5px] border-ink p-3 font-mono text-sm focus:outline-none focus:bg-white focus:shadow-[3px_3px_0_#2C1F14] transition-all";
  const selectClass = inputClass + " appearance-none cursor-pointer";
  const disabledInputClass = "w-full bg-ink/5 border-[2.5px] border-ink/30 p-3 font-mono text-sm text-ink/40 cursor-not-allowed";

  // Reusable jam_selesai field shown when is_selesai is checked
  const JamSelesaiField = () => (
    <AnimatePresence>
      {data.is_selesai && (
        <motion.div
          initial={{ opacity: 0, height: 0 }}
          animate={{ opacity: 1, height: 'auto' }}
          exit={{ opacity: 0, height: 0 }}
          className="flex flex-col gap-2 overflow-hidden"
        >
          <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70 flex items-center gap-1.5">
            <Clock size={11} /> Jam Selesai <span className="text-terra">*</span>
          </label>
          <input
            type="time"
            value={data.jam_selesai}
            onChange={e => setData('jam_selesai', e.target.value)}
            className={mode === 'edit' && !data.is_selesai ? disabledInputClass : inputClass}
            disabled={mode === 'edit' && !data.is_selesai}
          />
        </motion.div>
      )}
    </AnimatePresence>
  );

  return (
    <motion.div initial={{ opacity: 0 }} animate={{ opacity: 1 }} className="flex flex-col gap-10">
      {/* Header */}
      <header className="flex flex-col md:flex-row justify-between items-start md:items-end border-b-[3px] border-ink pb-6 gap-6">
        <div>
          <span className="bg-terra/10 text-terra border-[2.5px] border-ink text-[9px] font-bold uppercase tracking-widest px-3 py-1 inline-block mb-4">Workspace</span>
          <h1 className="text-3xl md:text-5xl font-instrument italic font-bold">Master Logbook</h1>
          <p className="font-mono text-xs font-bold text-ink/60 mt-4">
            {(logbooks ?? []).filter((lb: any) => lb.is_selesai).length} / {(logbooks ?? []).length} logbook selesai
          </p>
        </div>
        <div className="flex gap-3">
          <motion.button whileHover={{ y: -2 }} whileTap={{ scale: 0.97 }}
            onClick={() => openModal('lanjutkan')}
            className="flex items-center gap-2 border-[2.5px] border-ink px-6 py-3 font-mono text-xs font-bold uppercase tracking-widest bg-card shadow-hard-sm hover:shadow-hard transition-all">
            <GitBranch size={16} /> Lanjutkan Logbook
          </motion.button>
          <motion.button whileHover={{ y: -2 }} whileTap={{ scale: 0.97 }}
            onClick={() => openModal('baru')}
            className="btn-primary flex items-center gap-2 px-6 py-3">
            <Plus size={16} /> Buat Logbook Baru
          </motion.button>
        </div>
      </header>

      {/* Flash messages */}
      {flash?.success && (
        <div className="flex items-center gap-3 bg-sage/10 border-2 border-sage text-ink px-5 py-4 mt-4">
          <CheckCircle size={18} className="text-sage shrink-0" />
          <span className="font-mono text-[11px] font-bold">{flash.success}</span>
        </div>
      )}
      {(flash?.error || pageErrors?.error || (errors && Object.keys(errors).length > 0)) && (
        <div className="flex items-center gap-3 bg-terra/10 border-2 border-terra text-terra px-5 py-4 mt-4">
          <AlertCircle size={18} className="shrink-0" />
          <span className="font-mono text-[11px] font-bold">
            {flash?.error || pageErrors?.error || Object.values(errors)[0]}
          </span>
        </div>
      )}
      <AnimatePresence>
        {toastMsg && (
          <motion.div
            initial={{ opacity: 0, y: -10 }} animate={{ opacity: 1, y: 0 }} exit={{ opacity: 0, y: -10 }}
            className="flex items-center gap-3 bg-sage/10 border-2 border-sage text-ink px-5 py-4"
          >
            <CheckCircle size={18} className="text-sage shrink-0" />
            <span className="font-mono text-[11px] font-bold">{toastMsg}</span>
          </motion.div>
        )}
      </AnimatePresence>

      {/* Logbook List */}
      <section className="flex flex-col gap-6">
        <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b-[3px] border-ink pb-4">
            <h3 className="font-instrument text-3xl md:text-4xl italic font-bold text-ink">Riwayat Logbook</h3>
            <div className="flex items-center gap-2 w-full md:w-auto overflow-x-auto pb-1">
                <input type="date" value={startDate} onChange={e => setStartDate(e.target.value)} className="bg-white border-[2.5px] border-ink p-2 font-mono text-xs w-full md:w-auto" />
                <span className="font-bold text-ink">-</span>
                <input type="date" value={endDate} onChange={e => setEndDate(e.target.value)} className="bg-white border-[2.5px] border-ink p-2 font-mono text-xs w-full md:w-auto" />
                <button onClick={applyFilter} className="bg-ink text-white font-mono text-xs font-bold uppercase tracking-widest px-4 py-2 hover:bg-ink/80 transition-colors whitespace-nowrap border-[2.5px] border-ink">Filter</button>
            </div>
        </div>

        {(logbooks ?? []).length === 0 && (
          <div className="text-center py-24 border-[3px] border-dashed border-ink/20 bg-card">
            <BookOpen size={48} className="mx-auto text-ink/20 mb-4" />
            <p className="font-mono text-sm font-bold text-ink/40">Tidak ada data pada rentang tanggal yang dipilih.</p>
          </div>
        )}
        {(logbooks ?? []).map((lb: any, i: number) => (
          <motion.div key={lb.id} initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: i * 0.04 }}
            className={`border-[3px] border-ink shadow-hard bg-card p-6 flex flex-col gap-4 transition-all ${lb.is_selesai ? 'opacity-70' : ''}`}>

            {/* Parent Row */}
            <div className="flex flex-col md:flex-row gap-4 md:gap-8 items-start md:items-center">
              {/* Status indicator — NOT clickable directly */}
              <div
                className={`w-12 h-12 shrink-0 border-[2.5px] border-ink flex items-center justify-center shadow-hard-sm ${lb.is_selesai ? 'bg-sage' : 'bg-cream'}`}
                title={lb.is_selesai ? 'Selesai — ubah via form Edit' : 'Belum selesai — tandai via form'}
              >
                {lb.is_selesai && <Check size={20} className="text-ink" strokeWidth={3} />}
              </div>

              <div className="flex-1 min-w-0">
                <div className="flex flex-wrap gap-2 mb-2">
                  {lb.gsbpm && <span className="text-[9px] font-bold uppercase tracking-widest border-[2px] border-ink px-2 py-0.5 bg-terra/10 text-terra">{lb.gsbpm}</span>}
                </div>
                <h3 className={`font-instrument text-2xl font-bold ${lb.is_selesai ? 'line-through text-ink/50' : 'text-ink'}`}>{lb.deskripsi_kegiatan}</h3>
                <p className="font-mono text-xs text-ink/50 font-bold mt-1 truncate">{lb.jenis_kegiatan}</p>
              </div>

              <div className="flex flex-col items-start md:items-end gap-2 shrink-0">
                <span className="font-mono text-[10px] font-bold text-steel">{lb.tanggal_pengerjaan}</span>
                {lb.jam_mulai && <span className="font-mono text-[10px] font-bold text-ink/40">{lb.jam_mulai}</span>}
                {lb.link_bukti_dukung && (
                  <a href={lb.link_bukti_dukung} target="_blank" rel="noopener noreferrer"
                    className="flex items-center gap-1 text-[9px] font-bold text-terra hover:underline underline-offset-4">
                    <Link2 size={10} /> Bukti
                  </a>
                )}
                <span className={`text-[10px] font-bold uppercase border-2 border-ink px-2 py-0.5 ${lb.is_selesai ? 'bg-sage text-ink' : 'bg-terra/10 text-terra'}`}>
                  {lb.is_selesai ? 'SELESAI' : 'DRAFT'}
                </span>
                <div className="flex gap-2">
                  <button onClick={() => openModal('edit', lb)} className="text-[10px] font-bold uppercase border-2 border-ink px-2 py-0.5 bg-ink text-cream hover:bg-ink/80 transition-colors">Edit</button>
                  <button onClick={() => handleDelete(lb.id)} className="text-[10px] font-bold uppercase border-2 border-ink px-2 py-0.5 bg-terra text-white hover:bg-terra/80 transition-colors">Hapus</button>
                </div>
              </div>
            </div>

            {/* Subtasks */}
            {lb.subtasks && lb.subtasks.length > 0 && (
              <div className="ml-6 flex flex-col gap-3 border-l-[3px] border-ink/20 pl-4">
                {lb.subtasks.map((sub: any) => (
                  <div key={sub.id} className={`border-[2px] border-ink/40 bg-cream p-4 flex flex-col md:flex-row gap-3 md:gap-6 items-start md:items-center ${sub.is_selesai ? 'opacity-60' : ''}`}>
                    <span className="flex items-center gap-1 text-[9px] font-bold uppercase tracking-widest border-[2px] border-ink px-2 py-0.5 bg-ink/5 shrink-0"><GitBranch size={10}/> Lanjutan</span>
                    <div className="flex-1 min-w-0">
                      <span className="font-mono text-xs font-bold text-steel">{sub.tanggal_pengerjaan}</span>
                      {sub.deskripsi_kegiatan && <p className="font-mono text-[10px] text-ink/50 mt-0.5 truncate">{sub.deskripsi_kegiatan}</p>}
                    </div>
                    <div className="flex items-center gap-2 shrink-0">
                      {sub.link_bukti_dukung && (
                        <a href={sub.link_bukti_dukung} target="_blank" rel="noopener noreferrer"
                          className="flex items-center gap-1 text-[9px] font-bold text-terra hover:underline"><Link2 size={9}/> Bukti</a>
                      )}
                      <span className={`text-[9px] font-bold uppercase border border-ink px-1.5 py-0.5 ${sub.is_selesai ? 'bg-sage' : 'bg-terra/10 text-terra'}`}>
                        {sub.is_selesai ? 'SELESAI' : 'DRAFT'}
                      </span>
                      <button onClick={() => handleDelete(sub.id)} className="text-[9px] font-bold uppercase border border-ink px-1.5 py-0.5 bg-terra text-white hover:bg-terra/80 transition-colors">Hapus</button>
                    </div>
                  </div>
                ))}
              </div>
            )}
          </motion.div>
        ))}
      </section>

      {/* Modal */}
      <AnimatePresence>
        {isModalOpen && (
          <motion.div initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }}
            className="fixed inset-0 bg-ink/70 backdrop-blur-sm z-50 flex items-center justify-center p-4"
            onClick={() => setIsModalOpen(false)}>
            <motion.div initial={{ opacity: 0, scale: 0.95, y: 20 }} animate={{ opacity: 1, scale: 1, y: 0 }} exit={{ opacity: 0, scale: 0.95 }}
              className="bg-cream w-full max-w-2xl border-[3px] border-ink shadow-[8px_8px_0_#2C1F14] max-h-[90vh] overflow-y-auto"
              onClick={e => e.stopPropagation()}>
              
              {/* Modal Header */}
              <div className="flex justify-between items-center px-8 py-5 bg-ink">
                <div className="flex items-center gap-3">
                  {mode === 'lanjutkan' ? <GitBranch size={18} className="text-terra" /> : <BookOpen size={18} className="text-terra" />}
                  <span className="font-mono text-[11px] font-bold tracking-widest uppercase text-cream">
                    {mode === 'baru' ? 'Buat Logbook Baru' : mode === 'edit' ? 'Edit Logbook' : 'Melanjutkan Logbook'}
                  </span>
                </div>
                <button onClick={() => setIsModalOpen(false)} className="text-cream/50 hover:text-cream transition-colors"><X size={20} /></button>
              </div>

              <form className="p-8 flex flex-col gap-6" onSubmit={submitForm}>
                
                {/* ===== MODE: BUAT BARU & EDIT ===== */}
                {(mode === 'baru' || mode === 'edit') && (
                  <>
                    <div className="flex flex-col gap-2">
                      <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Tugas dari Tim <span className="text-terra">*</span></label>
                      <select value={data.jenis_kegiatan} onChange={e => setData('jenis_kegiatan', e.target.value)} className={selectClass} required>
                        <option value="">-- Pilih Tim --</option>
                        {TIM_OPTIONS.map(g => <option key={g} value={g}>{g}</option>)}
                      </select>
                      {errors.jenis_kegiatan && <span className="text-terra text-[10px] font-bold">{errors.jenis_kegiatan}</span>}
                    </div>

                    <div className="flex flex-col gap-2">
                        <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Jenis GSBPM</label>
                        <select value={data.gsbpm} onChange={e => setData('gsbpm', e.target.value)} className={selectClass}>
                          <option value="">-- Pilih GSBPM --</option>
                          {GSBPM_OPTIONS.map(g => <option key={g} value={g}>{g}</option>)}
                        </select>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <div className="flex flex-col gap-2">
                        <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Tanggal Pengerjaan <span className="text-terra">*</span></label>
                        <input type="date" value={data.tanggal_pengerjaan} onChange={e => setData('tanggal_pengerjaan', e.target.value)} className={inputClass} required />
                        {errors.tanggal_pengerjaan && <span className="text-terra text-[10px] font-bold">{errors.tanggal_pengerjaan}</span>}
                      </div>
                      <div className="flex flex-col gap-2">
                        <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Jam Mulai <span className="text-terra">*</span></label>
                        <input type="time" value={data.jam_mulai} onChange={e => setData('jam_mulai', e.target.value)} className={inputClass} required />
                        {errors.jam_mulai && <span className="text-terra text-[10px] font-bold">{errors.jam_mulai}</span>}
                      </div>
                    </div>

                    <div className="flex flex-col gap-2">
                      <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Keterangan / Deskripsi <span className="text-terra">*</span></label>
                      <textarea value={data.deskripsi_kegiatan} onChange={e => setData('deskripsi_kegiatan', e.target.value)}
                        placeholder="Jelaskan kegiatan yang dikerjakan..." rows={3}
                        className={inputClass + " resize-none"} required />
                      {errors.deskripsi_kegiatan && <span className="text-terra text-[10px] font-bold">{errors.deskripsi_kegiatan}</span>}
                    </div>

                    <div className="flex flex-col gap-2">
                      <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Link Bukti Dukung <span className="text-terra">*</span></label>
                      <input type="url" value={data.link_bukti_dukung} onChange={e => setData('link_bukti_dukung', e.target.value)}
                        placeholder="https://drive.google.com/..." className={inputClass} required />
                      {errors.link_bukti_dukung && <span className="text-terra text-[10px] font-bold">{errors.link_bukti_dukung}</span>}
                    </div>

                    {/* Checklist selesai */}
                    <div className="flex flex-col gap-3">
                      <label className="flex items-center gap-3 cursor-pointer group">
                        <div onClick={() => setData('is_selesai', !data.is_selesai)}
                          className={`w-10 h-10 border-[2.5px] border-ink flex items-center justify-center transition-all shadow-hard-sm ${data.is_selesai ? 'bg-sage' : 'bg-cream group-hover:bg-sage/20'}`}>
                          {data.is_selesai && <Check size={18} strokeWidth={3} />}
                        </div>
                        <span className="font-mono text-xs font-bold text-ink/70 uppercase tracking-widest">Tugas telah selesai dikerjakan</span>
                      </label>
                      {/* Jam selesai — only visible when is_selesai is checked; disabled in edit mode until checked */}
                      <AnimatePresence>
                        {data.is_selesai && (
                          <motion.div
                            initial={{ opacity: 0, height: 0 }} animate={{ opacity: 1, height: 'auto' }} exit={{ opacity: 0, height: 0 }}
                            className="flex flex-col gap-2 overflow-hidden pl-[52px]"
                          >
                            <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70 flex items-center gap-1.5">
                              <Clock size={11} /> Jam Selesai
                            </label>
                            <input
                              type="time"
                              value={data.jam_selesai}
                              onChange={e => setData('jam_selesai', e.target.value)}
                              className={inputClass}
                            />
                          </motion.div>
                        )}
                      </AnimatePresence>
                    </div>

                    {/* In EDIT mode: show jam_selesai in disabled state if not yet selesai */}
                    {mode === 'edit' && !data.is_selesai && (
                      <div className="flex flex-col gap-2 pl-[52px] opacity-50">
                        <label className="text-[10px] font-bold uppercase tracking-widest text-ink/50 flex items-center gap-1.5">
                          <Clock size={11} /> Jam Selesai (aktif saat selesai dicentang)
                        </label>
                        <input type="time" value="" disabled className={disabledInputClass} />
                      </div>
                    )}
                  </>
                )}

                {/* ===== MODE: LANJUTKAN ===== */}
                {mode === 'lanjutkan' && (
                  <>
                    {unfinishedLogbooks.length === 0 ? (
                      <div className="text-center py-10 bg-ink/5 border-2 border-dashed border-ink/20">
                        <p className="font-mono text-sm font-bold text-ink/60">Tidak ada logbook yang perlu dilanjutkan.</p>
                        <p className="font-mono text-xs text-ink/40 mt-1">Semua tugas telah selesai dikerjakan.</p>
                      </div>
                    ) : (
                      <>
                        <div className="flex flex-col gap-2">
                          <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Pilih Logbook Induk <span className="text-terra">*</span></label>
                          <select value={data.parent_logbook_id} onChange={e => setData('parent_logbook_id', e.target.value)} className={selectClass} required>
                            <option value="">-- Pilih logbook yang dilanjutkan --</option>
                            {unfinishedLogbooks.map((lb: any) => (
                              <option key={lb.id} value={lb.id}>{lb.deskripsi_kegiatan} ({lb.tanggal_pengerjaan})</option>
                            ))}
                          </select>
                        </div>

                        <div className="flex flex-col gap-2">
                          <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Tanggal Pengerjaan <span className="text-terra">*</span></label>
                          <input
                            type="date"
                            min={minDate}
                            max={today}
                            value={data.tanggal_pengerjaan}
                            onChange={e => { setData('tanggal_pengerjaan', e.target.value); setFrontendError(null); }}
                            className={inputClass}
                            required
                          />
                          {activeContinuationError && data.tanggal_pengerjaan && (
                            <span className="flex items-center gap-1.5 text-terra text-[10px] font-bold">
                              <AlertCircle size={12} /> {activeContinuationError}
                            </span>
                          )}
                          {errors.tanggal_pengerjaan && <span className="text-terra text-[10px] font-bold">{errors.tanggal_pengerjaan}</span>}
                        </div>

                        {/* Checklist selesai for lanjutkan */}
                        <div className="flex flex-col gap-3 mt-2">
                          <label className="flex items-center gap-3 cursor-pointer group">
                            <div onClick={() => setData('is_selesai', !data.is_selesai)}
                              className={`w-10 h-10 border-[2.5px] border-ink flex items-center justify-center transition-all shadow-hard-sm ${data.is_selesai ? 'bg-sage' : 'bg-cream group-hover:bg-sage/20'}`}>
                              {data.is_selesai && <Check size={18} strokeWidth={3} />}
                            </div>
                            <span className="font-mono text-xs font-bold text-ink/70 uppercase tracking-widest">Tugas induk telah selesai dikerjakan</span>
                          </label>
                          <AnimatePresence>
                            {data.is_selesai && (
                              <motion.div
                                initial={{ opacity: 0, height: 0 }} animate={{ opacity: 1, height: 'auto' }} exit={{ opacity: 0, height: 0 }}
                                className="flex flex-col gap-2 overflow-hidden pl-[52px]"
                              >
                                <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70 flex items-center gap-1.5">
                                  <Clock size={11} /> Jam Selesai
                                </label>
                                <input
                                  type="time"
                                  value={data.jam_selesai}
                                  onChange={e => setData('jam_selesai', e.target.value)}
                                  className={inputClass}
                                />
                              </motion.div>
                            )}
                          </AnimatePresence>
                        </div>
                      </>
                    )}
                  </>
                )}

                {/* Error banner */}
                {(frontendError || (errors && Object.keys(errors).length > 0)) && (
                  <div className="flex items-start gap-2 bg-terra/10 border-2 border-terra text-terra px-4 py-3">
                    <AlertCircle size={14} className="shrink-0 mt-0.5" />
                    <span className="font-mono text-[10px] font-bold leading-relaxed">
                      {frontendError || Object.values(errors)[0]}
                    </span>
                  </div>
                )}

                <div className="flex justify-end gap-3 pt-4 border-t-2 border-ink/10">
                  <button type="button" onClick={() => setIsModalOpen(false)}
                    className="border-[2.5px] border-ink px-6 py-3 font-mono text-xs font-bold uppercase tracking-widest bg-cream hover:bg-ink/5 transition-colors">
                    Batal
                  </button>
                  <button
                    type="submit"
                    disabled={processing || (mode === 'lanjutkan' && !!activeContinuationError && !!data.tanggal_pengerjaan && !!data.parent_logbook_id)}
                    className="btn-primary px-8 py-3 text-xs disabled:opacity-60 flex items-center gap-2"
                  >
                    {processing
                      ? <><span className="animate-spin border-2 border-white border-t-transparent rounded-full w-3 h-3" /> Menyimpan...</>
                      : 'Simpan Logbook'}
                  </button>
                </div>
              </form>
            </motion.div>
          </motion.div>
        )}
      </AnimatePresence>
    </motion.div>
  );
}
