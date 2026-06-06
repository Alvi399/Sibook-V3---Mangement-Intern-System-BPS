import React, { useState, useRef, useEffect } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { LogIn, LogOut, Upload, Info, X, Camera, MapPin, RefreshCw } from 'lucide-react';
import { usePage, router, useForm } from '@inertiajs/react';

export default function Presensi() {
  const { presensis, presensiToday, logbookToday, flash, errors } = usePage<any>().props;
  const urlParams = new URLSearchParams(window.location.search);
  const [startDate, setStartDate] = useState(urlParams.get('start_date') || '');
  const [endDate, setEndDate] = useState(urlParams.get('end_date') || '');

  const applyFilter = () => {
    router.get(route('presensi.index'), { start_date: startDate, end_date: endDate }, { preserveState: true });
  };

  const [isManualModalOpen, setIsManualModalOpen] = useState(false);
  const [currentTime, setCurrentTime] = useState('');
  const [currentDate, setCurrentDate] = useState('');

  // Location & WebRTC states
  const [location, setLocation] = useState({ lat: null as number | null, lng: null as number | null, address: 'Mengambil lokasi...' });
  const [isLocating, setIsLocating] = useState(false);
  
  const videoRef = useRef<HTMLVideoElement>(null);
  const [cameraActive, setCameraActive] = useState(false);
  const [photoData, setPhotoData] = useState<string | null>(null);
  const canvasRef = useRef<HTMLCanvasElement>(null);

  const { data, setData, post, processing, reset } = useForm({
    latitude: '',
    longitude: '',
    button_absen: 'datang',
    foto_bukti: '',
  });

  // Clock
  useEffect(() => {
    const updateTime = () => {
      const now = new Date();
      setCurrentTime(now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }));
      setCurrentDate(now.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }));
    };
    updateTime();
    const timer = setInterval(updateTime, 1000);
    return () => clearInterval(timer);
  }, []);

  // Set initial map pin when modal opens
  useEffect(() => {
    if (isManualModalOpen) {
      refreshLocation();
      startCamera();
    } else {
      stopCamera();
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [isManualModalOpen]);

  const refreshLocation = () => {
    setIsLocating(true);
    if ('geolocation' in navigator) {
      navigator.geolocation.getCurrentPosition(
        (position) => {
          const lat = position.coords.latitude;
          const lng = position.coords.longitude;
          setLocation({ lat, lng, address: `Sidoarjo (Akurasi: ${Math.round(position.coords.accuracy)}m)` });
          setData(d => ({ ...d, latitude: lat.toString(), longitude: lng.toString() }));
          setIsLocating(false);
        },
        (error) => {
          setLocation({ lat: null, lng: null, address: 'Gagal mendapatkan lokasi' });
          setIsLocating(false);
        },
        { enableHighAccuracy: true, timeout: 5000, maximumAge: 0 }
      );
    } else {
      setLocation({ lat: null, lng: null, address: 'Geolocation tidak didukung browser ini' });
      setIsLocating(false);
    }
  };

  const startCamera = async () => {
    try {
      const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
      if (videoRef.current) {
        videoRef.current.srcObject = stream;
        setCameraActive(true);
        setPhotoData(null);
      }
    } catch (err) {
      console.error("Camera access denied or error:", err);
      setCameraActive(false);
    }
  };

  const stopCamera = () => {
    if (videoRef.current && videoRef.current.srcObject) {
      const stream = videoRef.current.srcObject as MediaStream;
      const tracks = stream.getTracks();
      tracks.forEach(track => track.stop());
      videoRef.current.srcObject = null;
    }
    setCameraActive(false);
  };

  const capturePhoto = () => {
    if (videoRef.current && canvasRef.current) {
      const video = videoRef.current;
      const canvas = canvasRef.current;
      canvas.width = video.videoWidth;
      canvas.height = video.videoHeight;
      const ctx = canvas.getContext('2d');
      if (ctx) {
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        const dataUrl = canvas.toDataURL('image/jpeg', 0.8);
        setPhotoData(dataUrl);
        setData('foto_bukti', dataUrl);
      }
    }
  };

  const retakePhoto = () => {
    setPhotoData(null);
    setData('foto_bukti', '');
  };

  const submitPresensi = (tipe: 'datang' | 'pulang') => {
    if (!location.lat || !location.lng) {
      alert('Lokasi belum didapatkan. Harap izinkan akses lokasi dan coba lagi.');
      return;
    }
    router.post(route('presensi.store'), {
      button_absen: tipe,
      latitude: location.lat,
      longitude: location.lng,
    }, { preserveScroll: true });
  };

  const getLocation = (callback?: () => void) => {
    setIsLocating(true);
    if ('geolocation' in navigator) {
      navigator.geolocation.getCurrentPosition(
        (position) => {
          const lat = position.coords.latitude;
          const lng = position.coords.longitude;
          setLocation({ lat, lng, address: `Akurasi: ${Math.round(position.coords.accuracy)}m` });
          setData(d => ({ ...d, latitude: lat.toString(), longitude: lng.toString() }));
          setIsLocating(false);
          callback?.();
        },
        () => { setLocation({ lat: null, lng: null, address: 'Gagal mendapatkan lokasi' }); setIsLocating(false); },
        { enableHighAccuracy: true, timeout: 8000, maximumAge: 0 }
      );
    } else {
      setLocation({ lat: null, lng: null, address: 'Geolocation tidak didukung' }); setIsLocating(false);
    }
  };

  const submitManualForm = (e: React.FormEvent) => {
    e.preventDefault();
    if (!photoData) {
      alert('Harap ambil foto bukti presensi terlebih dahulu!');
      return;
    }
    // BUG5 FIX: use presensi.webrtc route, pass foto_bukti
    post(route('presensi.webrtc'), {
      onSuccess: () => {
        setIsManualModalOpen(false);
        reset();
        setPhotoData(null);
      }
    });
  };

  return (
    <motion.div 
      initial={{ opacity: 0 }}
      animate={{ opacity: 1 }}
      className="flex flex-col gap-10"
    >
      {/* Header with Clock */}
      <section className="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 pb-8 border-b-[3px] border-ink">
        <div>
          <h1 className="text-3xl md:text-5xl font-instrument italic tracking-tight font-bold text-ink leading-tight">Presensi Hari Ini</h1>
          <p className="font-mono text-xs md:text-sm uppercase font-bold text-steel mt-3 tracking-widest">{currentDate}</p>
        </div>
        <div className="font-display text-5xl md:text-7xl text-ink tracking-widest bg-card px-5 md:px-6 py-2 md:py-3 border-[3px] border-ink shadow-hard select-none">
          {currentTime || '--:--'}
        </div>
      </section>

      {/* Notifications handled by ToastContainer in Layout */}


      {/* Main Action Cards */}
      <section className="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {/* Datang */}
        <div className="bg-card border-[3px] border-ink shadow-hard p-6 sm:p-10 flex flex-col gap-6">
          <div className="flex justify-between items-start">
            <h2 className="font-instrument text-3xl md:text-4xl italic font-bold">Datang</h2>
            {presensiToday?.jam_datang ? (
                <span className="bg-ink text-cream px-3 py-1 text-[9px] md:text-[10px] font-bold uppercase tracking-widest border-2 border-ink text-center">Tercatat</span>
            ) : (
                <span className="bg-sage text-ink px-3 py-1 text-[9px] md:text-[10px] font-bold uppercase tracking-widest border-2 border-ink text-center">Belum Check In</span>
            )}
          </div>
          <div className="font-display text-5xl md:text-6xl text-ink/80 py-6 border-y-2 border-ink/10">
            {presensiToday?.jam_datang ? presensiToday.jam_datang.substring(0, 5) : '-- : --'}
          </div>
          <button 
            onClick={() => getLocation(() => submitPresensi('datang'))}
            disabled={!!presensiToday?.jam_datang || isLocating}
            className="flex items-center justify-center gap-3 bg-steel text-cream border-[3px] border-ink shadow-hard-sm py-4 font-bold uppercase text-xs tracking-widest hover:-translate-y-1 hover:-translate-x-1 hover:shadow-hard transition-all disabled:opacity-50 disabled:hover:translate-y-0 disabled:hover:translate-x-0 disabled:hover:shadow-hard-sm"
          >
            <LogIn size={18} />
            {isLocating ? 'Mengambil Lokasi...' : presensiToday?.jam_datang ? 'SUDAH TERCATAT' : 'PENCATATAN MASUK'}
          </button>
        </div>

        {/* Pulang */}
        <div className={`bg-card border-[3px] border-ink shadow-hard p-6 sm:p-10 flex flex-col gap-6 ${!presensiToday?.jam_datang ? 'opacity-60' : ''}`}>
          <div className="flex justify-between items-start">
            <h2 className="font-instrument text-3xl md:text-4xl italic font-bold">Pulang</h2>
            {presensiToday?.jam_pulang ? (
                 <span className="bg-ink text-cream px-3 py-1 text-[9px] md:text-[10px] font-bold uppercase tracking-widest border-2 border-ink text-center">Tercatat</span>
            ) : (
                <span className="bg-ink/5 text-ink/50 px-3 py-1 text-[9px] md:text-[10px] font-bold uppercase tracking-widest border-2 border-ink text-center">Menunggu</span>
            )}
          </div>
          <div className="font-display text-5xl md:text-6xl text-ink/80 py-6 border-y-2 border-ink/10">
            {presensiToday?.jam_pulang ? presensiToday.jam_pulang.substring(0, 5) : '-- : --'}
          </div>
          <button 
            disabled={!presensiToday?.jam_datang || !!presensiToday?.jam_pulang || isLocating}
            onClick={() => getLocation(() => submitPresensi('pulang'))}
            className="flex items-center justify-center gap-3 bg-terra text-cream border-[3px] border-ink shadow-hard-sm py-4 font-bold uppercase text-xs tracking-widest hover:-translate-y-1 hover:-translate-x-1 hover:shadow-hard transition-all disabled:opacity-50 disabled:bg-terra/50 disabled:hover:translate-y-0 disabled:hover:translate-x-0 disabled:hover:shadow-hard-sm"
          >
            <LogOut size={18} />
            {isLocating ? 'Mengambil Lokasi...' : presensiToday?.jam_pulang ? 'SUDAH TERCATAT' : 'PENCATATAN KELUAR'}
          </button>

          {/* LOGBOOK WARNING HINT */}
          {presensiToday?.jam_datang && !presensiToday?.jam_pulang && !logbookToday && (
            <motion.div 
              initial={{ opacity: 0, y: 10 }}
              animate={{ opacity: 1, y: 0 }}
              className="bg-terra/10 border-2 border-terra p-3 flex items-start gap-3 mt-2"
            >
              <Info size={16} className="text-terra shrink-0 mt-0.5" />
              <p className="text-[10px] font-bold text-terra leading-normal uppercase tracking-wider">
                Wajib mengisi atau melanjutkan logbook hari ini sebelum diizinkan melakukan presensi pulang.
              </p>
            </motion.div>
          )}
        </div>
      </section>

      {/* Manual Attendance Info */}
      <section className="bg-[#FAEEDD] border-[3px] border-ink shadow-hard p-8 flex flex-col md:flex-row gap-8 items-center cursor-pointer hover:bg-[#F2DDBE] transition-colors"
           onClick={() => setIsManualModalOpen(true)}>
        <div className="flex-1 flex items-start gap-4">
          <div className="w-12 h-12 bg-terra border-2 border-ink flex items-center justify-center text-cream shrink-0">
            <Camera size={24} />
          </div>
          <div>
            <h3 className="font-instrument text-2xl italic font-bold text-ink">Presensi WebRTC Camera</h3>
            <p className="text-xs font-mono font-bold text-ink/60 mt-1 leading-relaxed">
              Tekan di sini untuk melakukan pencatatan absensi menggunakan verifikasi kamera wajah sesuai dengan mandat sistem V3.
            </p>
          </div>
        </div>
        <button 
          className="btn-primary px-10 py-4 whitespace-nowrap"
        >
          Buka Kamera
        </button>
      </section>

      {/* History Table */}
      <section className="flex flex-col gap-6">
        <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b-[3px] border-ink pb-4">
            <h3 className="font-instrument text-3xl md:text-4xl italic font-bold text-ink inline-block">Riwayat Presensi</h3>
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
                <th className="p-4 md:p-5 font-bold uppercase text-[10px] tracking-widest border-r-2 border-cream/20">Datang</th>
                <th className="p-4 md:p-5 font-bold uppercase text-[10px] tracking-widest border-r-2 border-cream/20">Pulang</th>
                <th className="p-4 md:p-5 font-bold uppercase text-[10px] tracking-widest">Status</th>
              </tr>
            </thead>
            <tbody className="text-xs font-bold divide-y divide-ink/10">
              {presensis.length === 0 && (
                <tr>
                    <td colSpan={4} className="p-6 text-center font-normal text-ink/50 bg-white">Tidak ada data pada rentang tanggal yang dipilih.</td>
                </tr>
              )}
              {presensis.map((row: any, i: number) => {
                const dateRaw = new Date(row.created_at);
                const isTerlambat  = row.status_datang === 'Terlambat';
                const isPulangCepat = row.status_pulang === 'Pulang Cepat';

                const statusDatangColor = isTerlambat ? 'bg-terra text-cream' : 'bg-sage text-ink';
                const statusPulangColor = !row.status_pulang
                  ? 'bg-ink/10 text-ink/40'
                  : isPulangCepat
                    ? 'bg-steel text-cream'
                    : 'bg-sage text-ink';

                return (
                    <tr key={i} className={i % 2 === 1 ? 'bg-ink/5' : 'bg-white'}>
                    <td className="p-4 md:p-5 border-r-2 border-ink/10">{dateRaw.toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'})}</td>
                    <td className={`p-4 md:p-5 border-r-2 border-ink/10 ${isTerlambat ? 'text-terra' : ''}`}>
                        {row.jam_datang ? row.jam_datang.substring(0, 5) : '-'}
                    </td>
                    <td className="p-4 md:p-5 border-r-2 border-ink/10">
                        {row.jam_pulang ? row.jam_pulang.substring(0, 5) : <span className="text-ink/40 italic">Belum Pulang</span>}
                    </td>
                    <td className="p-4 md:p-5">
                        <div className="flex flex-col gap-1">
                          <span className={`${statusDatangColor} px-2 py-0.5 border-2 border-ink inline-block text-[9px] font-bold tracking-widest uppercase`}>
                            Masuk: {row.status_datang ? row.status_datang.toUpperCase() : '-'}
                          </span>
                          <span className={`${statusPulangColor} px-2 py-0.5 border-2 border-ink inline-block text-[9px] font-bold tracking-widest uppercase`}>
                            Pulang: {row.status_pulang ? row.status_pulang.toUpperCase() : 'BELUM'}
                          </span>
                        </div>
                    </td>
                    </tr>
                );
              })}
            </tbody>
          </table>
        </div>
      </section>

      {/* Modal Presensi Manual / Camera */}
      <AnimatePresence>
        {isManualModalOpen && (
          <div className="fixed inset-0 z-50 flex items-center justify-center p-4">
            <motion.div 
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              exit={{ opacity: 0 }}
              onClick={() => setIsManualModalOpen(false)}
              className="absolute inset-0 bg-ink/60 backdrop-blur-sm cursor-pointer"
            />
            
            <motion.div 
              initial={{ opacity: 0, scale: 0.95, y: 20 }}
              animate={{ opacity: 1, scale: 1, y: 0 }}
              exit={{ opacity: 0, scale: 0.95, y: 20 }}
              className="bg-card w-full max-w-2xl relative flex flex-col border-[3px] border-ink shadow-hard max-h-[90vh]"
            >
              <div className="flex justify-between items-center p-6 border-b-[3px] border-ink bg-white shrink-0">
                <h2 className="font-instrument text-3xl font-bold italic">Presensi Kamera (WebRTC)</h2>
                <button 
                  onClick={() => setIsManualModalOpen(false)}
                  className="p-1 hover:bg-ink/10 transition-colors border-2 border-transparent hover:border-ink"
                >
                  <X size={20} />
                </button>
              </div>

              <div className="p-6 overflow-y-auto flex-1 flex flex-col gap-6" style={{ minHeight: '400px' }}>
                <form id="presensi-form" onSubmit={submitManualForm} className="flex flex-col gap-6">
                
                {/* Tipe Presensi */}
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Tipe Presensi</label>
                  <select 
                    value={data.button_absen} 
                    onChange={e => setData('button_absen', e.target.value)} 
                    className="w-full bg-cream border-[2.5px] border-ink p-4 font-mono text-sm focus:outline-none focus:bg-white focus:shadow-[3px_3px_0_#2C1F14] transition-all appearance-none cursor-pointer"
                  >
                    <option value="datang">Datang</option>
                    <option value="pulang">Pulang</option>
                  </select>
                </div>

                {/* Info Lokasi (Map) */}
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Lokasi Saat Ini</label>
                  <div className="bg-cream border-[2.5px] border-ink p-4 flex items-center justify-between">
                    <div className="flex items-center gap-3">
                      <div className="w-10 h-10 bg-sage border-2 border-ink flex items-center justify-center shrink-0">
                        <MapPin size={20} className="text-ink" />
                      </div>
                      <div>
                        <p className="font-mono font-bold text-xs">{location.address}</p>
                        {location.lat && location.lng && (
                            <p className="font-mono text-[9px] text-ink/60 mt-1 uppercase">Lat: {location.lat.toFixed(4)}, Long: {location.lng.toFixed(4)}</p>
                        )}
                      </div>
                    </div>
                    <button 
                        type="button"
                        onClick={refreshLocation}
                        disabled={isLocating}
                        className={`bg-white border-2 border-ink p-2 hover:bg-ink hover:text-cream transition-colors group ${isLocating ? 'opacity-50 cursor-not-allowed' : ''}`}
                    >
                      <RefreshCw size={16} className={`group-hover:rotate-180 transition-transform duration-500 ${isLocating ? 'animate-spin' : ''}`} />
                    </button>
                  </div>
                </div>

                {/* Foto Bukti */}
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">
                    Foto Bukti Wajah <span className="text-terra">*</span>
                  </label>
                  
                  {/* Camera Frame */}
                  <div className="w-full aspect-video bg-ink rounded-lg relative overflow-hidden flex flex-col items-center justify-center border-[3px] border-ink shadow-hard-sm">
                    {!photoData && (
                        <video 
                            ref={videoRef}
                            autoPlay 
                            playsInline 
                            className="absolute inset-0 w-full h-full object-cover"
                        />
                    )}

                    {photoData && (
                        <img 
                            src={photoData} 
                            alt="Captured frame" 
                            className="absolute inset-0 w-full h-full object-cover"
                        />
                    )}

                    {!photoData && (
                        <div className="absolute top-4 left-4 flex items-center gap-2 bg-ink/50 backdrop-blur-sm pl-2 pr-4 py-1 rounded-full border border-white/10">
                            <div className="w-2 h-2 rounded-full bg-terra animate-pulse"></div>
                            <span className="font-mono text-[10px] font-bold text-white tracking-widest">LIVE WebRTC</span>
                        </div>
                    )}
                    
                    {!cameraActive && !photoData && (
                        <>
                            <Camera size={48} className="text-white/20 mb-2" />
                            <p className="font-mono text-xs text-white/50">Memuat akses kamera...</p>
                        </>
                    )}

                    {/* Hidden canvas for capturing */}
                    <canvas ref={canvasRef} className="hidden" />
                  </div>

                  {!photoData ? (
                    <button 
                        type="button"
                        onClick={capturePhoto}
                        disabled={!cameraActive}
                        className="w-full bg-steel text-white border-[3px] border-ink py-4 font-bold uppercase tracking-widest text-sm shadow-hard-sm hover:shadow-hard hover:-translate-y-1 active:translate-y-0.5 active:shadow-none transition-all flex items-center justify-center gap-3 mt-2 disabled:opacity-50"
                    >
                        <Camera size={18} />
                        Ambil Foto Verifikasi
                    </button>
                  ) : (
                    <button 
                        type="button"
                        onClick={retakePhoto}
                        className="w-full bg-white text-ink border-[3px] border-ink py-4 font-bold uppercase tracking-widest text-sm shadow-hard-sm hover:bg-cream hover:-translate-y-1 active:translate-y-0.5 active:shadow-none transition-all flex items-center justify-center gap-3 mt-2"
                    >
                        <RefreshCw size={18} />
                        Ulangi Foto
                    </button>
                  )}
                </div>

                </form>
              </div>

              {/* Footer Actions */}
              <div className="p-6 border-t-[3px] border-ink bg-white flex justify-end gap-4 shrink-0">
                <button 
                  onClick={() => setIsManualModalOpen(false)}
                  type="button"
                  className="px-6 py-3 font-bold uppercase tracking-widest text-xs border-[2.5px] border-ink hover:bg-ink/5 transition-colors"
                >
                  Tutup
                </button>
                <button 
                  type="submit"
                  form="presensi-form"
                  disabled={processing || !photoData || !location.lat}
                  className="btn-primary px-8 py-3 text-xs disabled:opacity-50 disabled:hover:translate-y-0 disabled:hover:shadow-none"
                >
                  {processing ? 'Menyimpan...' : 'Kirim Ke Server'}
                </button>
              </div>

            </motion.div>
          </div>
        )}
      </AnimatePresence>
    </motion.div>
  );
}
