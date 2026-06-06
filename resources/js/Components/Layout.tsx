import React, { useState, useEffect } from 'react';
import Sidebar from './Sidebar';
import ToastContainer from './Toast';
import { Menu, X } from 'lucide-react';
import { motion, AnimatePresence } from 'motion/react';
import { Link, usePage } from '@inertiajs/react';

export default function Layout({ children }: { children: React.ReactNode }) {
  const { auth } = usePage<any>().props;
  const user = auth?.user;
  const initials = user?.name
    ? user.name.split(' ').map((n: string) => n[0]).join('').substring(0, 2).toUpperCase()
    : 'ME';

  const [isSidebarOpen, setIsSidebarOpen] = useState(false);
  const [isMobile, setIsMobile] = useState(false);

  useEffect(() => {
    const checkMobile = () => {
      const mobile = window.innerWidth < 1024;
      setIsMobile(mobile);
      setIsSidebarOpen(!mobile);
    };
    checkMobile();
    window.addEventListener('resize', checkMobile);
    return () => window.removeEventListener('resize', checkMobile);
  }, []);

  const toggleSidebar = () => setIsSidebarOpen(!isSidebarOpen);

  return (
    <div className="flex min-h-screen bg-cream overflow-hidden relative">
      {/* Global Toast Notifications */}
      <ToastContainer />

      {/* Mobile Backdrop */}
      <AnimatePresence>
        {isMobile && isSidebarOpen && (
          <motion.div
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            onClick={() => setIsSidebarOpen(false)}
            className="fixed inset-0 bg-ink/40 backdrop-blur-sm z-40 lg:hidden"
          />
        )}
      </AnimatePresence>

      <div className={`${isMobile ? 'fixed inset-y-0 left-0 z-50' : 'relative'} transition-all duration-300`}>
        <Sidebar isOpen={isSidebarOpen} onNavClick={() => isMobile && setIsSidebarOpen(false)} />
      </div>

      <main className="flex-1 overflow-y-auto bg-cream flex flex-col h-screen relative">
        <header className="flex justify-between items-center px-4 md:px-8 py-4 md:py-5 border-b-[3px] border-ink bg-card sticky top-0 z-30">
          <div className="flex items-center gap-4 md:gap-6">
            <motion.button
              onClick={toggleSidebar}
              whileHover={{ scale: 1.05 }}
              whileTap={{ scale: 0.95 }}
              className="bg-white border-2 border-ink p-2 shadow-hard-sm hover:-translate-y-0.5 active:translate-y-0 transition-all flex items-center justify-center"
            >
              {isSidebarOpen ? <X size={20} /> : <Menu size={20} />}
            </motion.button>
            <div className="flex items-center gap-3 text-[9px] md:text-[10px] tracking-widest uppercase font-mono text-steel font-bold">
              <span className="relative flex h-2 w-2">
                <span className="animate-ping absolute inline-flex h-full w-full rounded-full bg-sage opacity-75"></span>
                <span className="relative inline-flex rounded-full h-2 w-2 bg-sage border border-ink"></span>
              </span>
              <span className="hidden sm:inline">System Operational</span>
              <span className="sm:hidden">Active</span>
            </div>
          </div>

          <Link
            href="/profile"
            className="flex items-center gap-2 md:gap-3 bg-ink text-cream border-[2.5px] border-ink rounded px-2 py-1.5 shadow-hard-sm transition-transform active:translate-y-[2px] active:translate-x-[2px] active:shadow-none hover:-translate-y-[1px] hover:-translate-x-[1px]"
          >
            <div className="w-6 h-6 md:w-7 md:h-7 bg-terra border-[2px] border-cream rounded-sm flex items-center justify-center text-[10px] font-bold font-mono text-cream">
              {initials}
            </div>
            <span className="text-[10px] md:text-[11px] font-mono font-bold tracking-wide pr-1 md:pr-2 max-w-[120px] truncate">
              {user?.name ?? 'Pengguna'}
            </span>
          </Link>
        </header>

        <div className="p-4 md:p-8 lg:p-12 flex-1 overflow-y-auto">
          {children}
        </div>
      </main>
    </div>
  );
}
