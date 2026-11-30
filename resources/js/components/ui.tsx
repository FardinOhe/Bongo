import { useEffect, useRef, useState, type ImgHTMLAttributes, type ReactNode } from 'react';
import { X } from 'lucide-react';
import type { FlagCode } from '../data';
import { siteConfig } from '../config';

/* ---------- Logo (Bongo Overseas globe mark) ---------- */
export function LogoMark({ className = 'h-12 w-12' }: { className?: string }) {
  return (
    <img
      src={siteConfig.logo}
      alt=""
      aria-hidden="true"
      width={256}
      height={256}
      decoding="async"
      className={`shrink-0 object-contain drop-shadow-[0_4px_10px_rgba(6,38,91,0.25)] ${className}`}
    />
  );
}

/* ---------- Flags (inline SVG – no network dependency) ---------- */
export function Flag({ code, className = 'h-6 w-6' }: { code: FlagCode; className?: string }) {
  // Horizontal stripes top→bottom (vertical for md). Add more countries here as needed.
  const stripes: Record<string, string[]> = {
    pl: ['#FFFFFF', '#DC143C'],
    rs: ['#C6363C', '#0C4076', '#FFFFFF'],
    ua: ['#0057B7', '#FFD700'],
    lt: ['#FDB913', '#006A44', '#C1272D'],
    md: ['#0046AE', '#FFD200', '#CC092F'], // vertical
    de: ['#000000', '#DD0000', '#FFCE00'],
    hu: ['#CE2939', '#FFFFFF', '#477050'],
    ro: ['#002B7F', '#FCD116', '#CE1126'], // vertical
    bg: ['#FFFFFF', '#00966E', '#D62612'],
    ee: ['#0072CE', '#000000', '#FFFFFF'],
    lv: ['#9E3039', '#FFFFFF', '#9E3039'],
  };
  const code2 = (code || '').toLowerCase();
  const colors = stripes[code2] ?? ['#E2E8F0', '#94A3B8']; // unknown code → neutral
  const vertical = code2 === 'md' || code2 === 'ro';
  return (
    <span className={`inline-block overflow-hidden rounded-full ring-2 ring-white shadow ${className}`} aria-hidden="true">
      <svg viewBox="0 0 30 30" className="h-full w-full">
        {colors.map((c, i, a) =>
          vertical ? (
            <rect key={i} x={(30 / a.length) * i} width={30 / a.length + 0.5} height="30" fill={c} />
          ) : (
            <rect key={i} y={(30 / a.length) * i} width="30" height={30 / a.length + 0.5} fill={c} />
          ),
        )}
        {code2 === 'md' && <ellipse cx="15" cy="15" rx="3" ry="4.2" fill="#8C6D2C" />}
      </svg>
    </span>
  );
}

/* ---------- Image with skeleton + graceful fallback ---------- */
type SmartImageProps = ImgHTMLAttributes<HTMLImageElement> & { wrapperClassName?: string; fallbackLabel?: string };

export function SmartImage({ wrapperClassName = '', className = '', fallbackLabel, alt, ...rest }: SmartImageProps) {
  const [state, setState] = useState<'loading' | 'loaded' | 'error'>('loading');
  return (
    <div className={`relative overflow-hidden bg-gradient-to-br from-royal/30 via-sky-soft to-navy/30 ${wrapperClassName}`}>
      {state === 'loading' && <div className="absolute inset-0 animate-pulse bg-gradient-to-br from-sky-soft to-royal/20" />}
      {state === 'error' ? (
        <div role="img" aria-label={alt} className="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-[#06265B] via-[#0757B8] to-[#06265B]">
          <LogoMark className="h-16 w-16 opacity-50" />
          {fallbackLabel && <span className="sr-only">{fallbackLabel}</span>}
        </div>
      ) : (
        <img
          alt={alt}
          {...rest}
          onLoad={() => setState('loaded')}
          onError={() => setState('error')}
          className={`${className} transition-opacity duration-700 ${state === 'loaded' ? 'opacity-100' : 'opacity-0'}`}
        />
      )}
    </div>
  );
}

/* ---------- Section heading with gold rules ---------- */
export function SectionHeading({ title, subtitle, id }: { title: string; subtitle?: string; id?: string }) {
  return (
    <div className="reveal mx-auto mb-10 max-w-2xl text-center sm:mb-12">
      <div className="flex items-center justify-center gap-4 sm:gap-6">
        <span className="h-0.5 w-10 rounded bg-gradient-to-r from-transparent to-gold sm:w-28" />
        <h2 id={id} className="text-3xl font-extrabold tracking-tight text-navy sm:text-4xl">
          {title}
        </h2>
        <span className="h-0.5 w-10 rounded bg-gradient-to-l from-transparent to-gold sm:w-28" />
      </div>
      {subtitle && <p className="mt-3 text-base text-navy/70">{subtitle}</p>}
    </div>
  );
}

/* ---------- Scroll reveal ---------- */
export function useReveal() {
  useEffect(() => {
    const els = document.querySelectorAll<HTMLElement>('.reveal');
    if (!('IntersectionObserver' in window)) {
      els.forEach((el) => el.classList.add('is-visible'));
      return;
    }
    const io = new IntersectionObserver(
      (entries) =>
        entries.forEach((e) => {
          if (e.isIntersecting) {
            e.target.classList.add('is-visible');
            io.unobserve(e.target);
          }
        }),
      { threshold: 0.12, rootMargin: '0px 0px -40px 0px' },
    );
    els.forEach((el) => io.observe(el));
    return () => io.disconnect();
  }, []);
}

/* ---------- Accessible modal ---------- */
export function Modal({ open, onClose, title, children }: { open: boolean; onClose: () => void; title: string; children: ReactNode }) {
  const panelRef = useRef<HTMLDivElement>(null);
  useEffect(() => {
    if (!open) return;
    const prev = document.activeElement as HTMLElement | null;
    const onKey = (e: KeyboardEvent) => e.key === 'Escape' && onClose();
    document.addEventListener('keydown', onKey);
    document.body.style.overflow = 'hidden';
    panelRef.current?.focus();
    return () => {
      document.removeEventListener('keydown', onKey);
      document.body.style.overflow = '';
      prev?.focus();
    };
  }, [open, onClose]);

  if (!open) return null;
  return (
    <div className="fixed inset-0 z-[60] flex items-end justify-center p-0 sm:items-center sm:p-6" role="dialog" aria-modal="true" aria-label={title}>
      <button aria-label="Close dialog" className="absolute inset-0 bg-navy-900/70 backdrop-blur-sm" onClick={onClose} />
      <div
        ref={panelRef}
        tabIndex={-1}
        className="relative max-h-[92vh] w-full max-w-2xl animate-fadeUp overflow-y-auto rounded-t-3xl bg-white shadow-2xl outline-none sm:rounded-3xl"
      >
        <button
          onClick={onClose}
          aria-label="Close"
          className="absolute right-4 top-4 z-10 grid h-10 w-10 place-items-center rounded-full bg-white/90 text-navy shadow transition hover:bg-gold"
        >
          <X className="h-5 w-5" />
        </button>
        {children}
      </div>
    </div>
  );
}

/* ---------- WhatsApp glyph (brand mark, not in lucide) ---------- */
export function WhatsAppIcon({ className = 'h-5 w-5' }: { className?: string }) {
  return (
    <svg viewBox="0 0 24 24" className={className} fill="currentColor" aria-hidden="true">
      <path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.7.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35zM12.05 21.5h-.01a9.43 9.43 0 0 1-4.8-1.32l-.35-.2-3.56.93.95-3.47-.22-.36a9.4 9.4 0 0 1-1.44-5.02c0-5.2 4.23-9.43 9.44-9.43a9.38 9.38 0 0 1 9.43 9.44c0 5.2-4.23 9.43-9.44 9.43zm8.03-17.46A11.27 11.27 0 0 0 12.05.71C5.8.71.7 5.8.7 12.06c0 2 .52 3.95 1.52 5.67L.6 23.6l6.02-1.58a11.33 11.33 0 0 0 5.42 1.38h.01c6.25 0 11.35-5.09 11.35-11.35 0-3.03-1.18-5.88-3.32-8.02z" />
    </svg>
  );
}
