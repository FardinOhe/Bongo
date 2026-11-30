import { useCallback, useEffect, useRef, useState, type CSSProperties, type PointerEvent } from 'react';
import { ArrowRight, Briefcase, Check, Compass, FileCheck2, Play, Plane, ShieldCheck } from 'lucide-react';
import { destinations, heroSlides, processSteps } from '../data';
import { img, srcSet } from '../config';
import { Flag } from './ui';

const SLIDE_MS = 6500;
const STEP_MS = 1400;

export function PlaneArt({ className = '' }: { className?: string }) {
  return (
    <svg viewBox="0 0 120 50" className={className} aria-hidden="true">
      <defs>
        <linearGradient id="trail" x1="0" x2="1">
          <stop offset="0" stopColor="#fff" stopOpacity="0" />
          <stop offset="1" stopColor="#fff" stopOpacity=".9" />
        </linearGradient>
      </defs>
      <path d="M0 38 C30 34 50 30 70 24" stroke="url(#trail)" strokeWidth="2" fill="none" />
      <g transform="translate(64 6)">
        <path d="M2 18 L48 6 Q54 5 52 9 L8 24 Z" fill="#F7FAFF" />
        <path d="M24 13 L34 0 L39 1 L33 15 Z" fill="#DCE7F7" />
        <path d="M18 20 L26 30 L31 29 L27 18 Z" fill="#C9D8EE" />
        <path d="M4 18 L1 10 L5 10 L10 16 Z" fill="#0757B8" />
        <circle cx="44" cy="9" r="1.2" fill="#06265B" />
      </g>
    </svg>
  );
}

function usePrefersReducedMotion() {
  const [reduced, setReduced] = useState(false);
  useEffect(() => {
    const mq = window.matchMedia('(prefers-reduced-motion: reduce)');
    setReduced(mq.matches);
    const on = () => setReduced(mq.matches);
    mq.addEventListener('change', on);
    return () => mq.removeEventListener('change', on);
  }, []);
  return reduced;
}

/** Plane flying along a curved route, drawing a dashed trail behind it. */
function FlightPath({ animate }: { animate: boolean }) {
  const route = 'M -80 520 C 260 470, 420 180, 760 210 S 1240 120, 1560 -40';
  return (
    <svg className="pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 1440 800" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
      <defs>
        <linearGradient id="routeGrad" x1="0" x2="1">
          <stop offset="0" stopColor="#F4A900" stopOpacity="0" />
          <stop offset=".5" stopColor="#FFD66B" stopOpacity=".7" />
          <stop offset="1" stopColor="#FFFFFF" stopOpacity=".2" />
        </linearGradient>
      </defs>
      <path d={route} fill="none" stroke="url(#routeGrad)" strokeWidth="1.6" strokeDasharray="2 10" strokeLinecap="round" />
      {animate ? (
        <g>
          <g transform="translate(-26 -12)">
            <path d="M2 14 L44 4 Q50 3 48 7 L8 20 Z" fill="#FFFFFF" />
            <path d="M22 10 L32 -2 L37 -1 L31 12 Z" fill="#E3ECFA" />
            <path d="M16 16 L24 26 L29 25 L25 14 Z" fill="#CFDDF2" />
            <path d="M4 14 L1 6 L5 6 L10 12 Z" fill="#F4A900" />
          </g>
          <animateMotion dur="16s" repeatCount="indefinite" rotate="auto" path={route} keyPoints="0;1" keyTimes="0;1" calcMode="linear" />
        </g>
      ) : (
        <g transform="translate(760 210) rotate(-8) translate(-26 -12)">
          <path d="M2 14 L44 4 Q50 3 48 7 L8 20 Z" fill="#FFFFFF" />
          <path d="M4 14 L1 6 L5 6 L10 12 Z" fill="#F4A900" />
        </g>
      )}
    </svg>
  );
}

function SplitWords({ text, className = '', delay = 0 }: { text: string; className?: string; delay?: number }) {
  return (
    <span className="block">
      {text.split(' ').map((w, i) => (
        <span key={i} className="word-mask mr-[0.22em] last:mr-0">
          <span className={`word ${className}`} style={{ animationDelay: `${delay + i * 110}ms` }}>
            {w}
          </span>
        </span>
      ))}
    </span>
  );
}

/** Glass card: Dhaka → destination route + animated application steps. */
function JourneyCard({ city, country, reduced }: { city: string; country: string; reduced: boolean }) {
  const [done, setDone] = useState(reduced ? processSteps.length : 0);

  useEffect(() => {
    if (reduced) {
      setDone(processSteps.length);
      return;
    }
    // Tick steps one by one, hold when complete, then restart
    const t = window.setTimeout(
      () => setDone((d) => (d >= processSteps.length ? 0 : d + 1)),
      done >= processSteps.length ? STEP_MS * 3 : STEP_MS,
    );
    return () => window.clearTimeout(t);
  }, [done, reduced]);

  return (
    <div className="relative overflow-hidden rounded-[2rem] border border-white/15 bg-gradient-to-br from-[#06265B]/80 via-[#041A40]/70 to-[#0757B8]/40 p-7 shadow-[0_30px_80px_-20px_rgba(0,0,0,0.6)] backdrop-blur-2xl">
      {/* sheen */}
      <span className="pointer-events-none absolute -right-24 -top-24 h-64 w-64 rounded-full bg-gold/20 blur-3xl" />
      <span className="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/60 to-transparent" />

      <p className="text-[11px] font-bold uppercase tracking-[0.25em] text-gold">Your journey to Europe</p>

      {/* Route */}
      <div className="mt-5 flex items-center gap-3">
        <div className="min-w-0">
          <p className="text-2xl font-extrabold leading-none">DAC</p>
          <p className="mt-1 truncate text-xs text-white/60">Dhaka, Bangladesh</p>
        </div>
        <div className="relative mx-1 h-8 flex-1">
          <span className="absolute inset-x-0 top-1/2 border-t-2 border-dashed border-white/25" />
          <span className={`absolute top-1/2 ${reduced ? 'left-1/2 -translate-x-1/2 -translate-y-1/2' : 'route-plane'}`}>
            <span className="grid h-8 w-8 place-items-center rounded-full bg-gold text-navy shadow-[0_0_20px_rgba(244,169,0,0.7)]">
              <Plane className="h-4 w-4" />
            </span>
          </span>
        </div>
        <div className="min-w-0 text-right">
          <p key={city} className="rise-in text-2xl font-extrabold uppercase leading-none">{city.slice(0, 3)}</p>
          <p key={`${city}-c`} className="rise-in mt-1 truncate text-xs text-white/60">{city}, {country}</p>
        </div>
      </div>

      {/* Steps */}
      <ol className="mt-7 space-y-3">
        {processSteps.map((s, i) => {
          const isDone = i < done;
          const isCurrent = i === done;
          return (
            <li
              key={i}
              className={`flex items-center gap-3 rounded-2xl border px-4 py-3 transition-all duration-500 ${
                isDone
                  ? 'border-gold/30 bg-gold/10'
                  : isCurrent
                    ? 'border-white/25 bg-white/10'
                    : 'border-white/10 bg-white/[0.03]'
              }`}
            >
              <span
                className={`grid h-8 w-8 shrink-0 place-items-center rounded-full text-sm font-bold transition-all duration-500 ${
                  isDone ? 'scale-100 bg-gold text-navy' : 'bg-white/10 text-white/70'
                }`}
              >
                {isDone ? <Check className="h-4 w-4" strokeWidth={3} /> : i + 1}
              </span>
              <span className={`text-sm font-semibold transition-colors duration-500 ${isDone ? 'text-white' : 'text-white/70'}`}>
                {s.title} {s.title2}
              </span>
              {isCurrent && !reduced && <span className="ml-auto h-2 w-2 animate-ping rounded-full bg-gold" />}
            </li>
          );
        })}
      </ol>

      {/* Destinations */}
      <div className="mt-6 flex items-center gap-3 border-t border-white/10 pt-5">
        <span className="flex -space-x-2">
          {destinations.map((d) => (
            <Flag key={d.id} code={d.flag} className="h-7 w-7" />
          ))}
        </span>
        <span className="text-xs font-semibold text-white/80">{destinations.map((d) => d.name).join(' · ')}</span>
      </div>
    </div>
  );
}

export default function Hero({ onWatchVideo }: { onWatchVideo: () => void }) {
  const reduced = usePrefersReducedMotion();
  const [active, setActive] = useState(0);
  const [loaded, setLoaded] = useState<Record<number, boolean>>({ 0: true });
  const [paused, setPaused] = useState(false);
  const sectionRef = useRef<HTMLElement>(null);

  // Autoplay slideshow
  useEffect(() => {
    if (reduced || paused) return;
    const t = window.setTimeout(() => setActive((a) => (a + 1) % heroSlides.length), SLIDE_MS);
    return () => window.clearTimeout(t);
  }, [active, reduced, paused]);

  // Mount the current and next slide only (saves bandwidth)
  useEffect(() => {
    const next = (active + 1) % heroSlides.length;
    setLoaded((l) => (l[active] && l[next] ? l : { ...l, [active]: true, [next]: true }));
  }, [active]);

  // Mouse parallax (desktop pointers only)
  const onMove = useCallback(
    (e: PointerEvent) => {
      if (reduced || e.pointerType !== 'mouse' || !sectionRef.current) return;
      const r = sectionRef.current.getBoundingClientRect();
      sectionRef.current.style.setProperty('--mx', (((e.clientX - r.left) / r.width) * 2 - 1).toFixed(3));
      sectionRef.current.style.setProperty('--my', (((e.clientY - r.top) / r.height) * 2 - 1).toFixed(3));
    },
    [reduced],
  );
  const onLeave = () => {
    sectionRef.current?.style.setProperty('--mx', '0');
    sectionRef.current?.style.setProperty('--my', '0');
  };

  const slide = heroSlides[active];

  return (
    <section
      id="home"
      ref={sectionRef}
      onPointerMove={onMove}
      onPointerLeave={onLeave}
      aria-labelledby="hero-title"
      className="relative isolate overflow-hidden bg-navy-900 text-white"
    >
      {/* ---------- Background slideshow ---------- */}
      <div className="absolute inset-0 -z-10" aria-roledescription="carousel" aria-label="European destinations">
        {heroSlides.map((s, i) =>
          loaded[i] ? (
            <div
              key={s.id}
              className={`absolute inset-0 transition-opacity duration-[1600ms] ease-in-out ${i === active ? 'opacity-100' : 'opacity-0'}`}
              aria-hidden={i !== active}
            >
              <img
                src={img(s.id, 1600)}
                srcSet={srcSet(s.id, [800, 1200, 1600, 2200])}
                sizes="100vw"
                alt={i === active ? s.alt : ''}
                fetchPriority={i === 0 ? 'high' : 'low'}
                decoding="async"
                className={`h-full w-full object-cover ${i === active && !reduced ? 'kenburns' : ''}`}
                key={i === active ? `on-${active}` : 'off'}
              />
            </div>
          ) : null,
        )}
        {/* Cinematic overlays */}
        <div className="absolute inset-0 bg-gradient-to-r from-[#041A40]/95 via-[#041A40]/65 via-45% to-[#041A40]/20" />
        <div className="absolute inset-0 bg-gradient-to-t from-[#041A40] via-transparent to-[#041A40]/50" />
        <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_75%_40%,rgba(244,169,0,0.16),transparent_55%)]" />
        {/* Floating light orbs */}
        <span className="orb absolute -left-24 top-1/3 h-72 w-72 rounded-full bg-royal/30 blur-3xl" />
        <span className="orb absolute right-1/4 top-10 h-56 w-56 rounded-full bg-gold/20 blur-3xl [animation-delay:-6s]" />
      </div>

      <FlightPath animate={!reduced} />

      <div className="container-x relative grid min-h-[100svh] items-center gap-12 pb-40 pt-32 lg:grid-cols-[1.1fr_.9fr] lg:pb-44 lg:pt-28">
        {/* ---------- Copy ---------- */}
        <div className="max-w-2xl">
          <p className="rise-in mb-6 inline-flex items-center gap-2 whitespace-nowrap rounded-full border border-white/15 bg-white/10 px-4 py-2 text-[10px] font-bold uppercase tracking-[0.14em] text-white/90 backdrop-blur-md sm:gap-3 sm:text-xs sm:tracking-[0.25em]">
            <span className="h-1.5 w-1.5 rounded-full bg-gold shadow-[0_0_12px_#F4A900]" />
            Work <span className="text-gold">•</span> Visa <span className="text-gold">•</span> Build your career
          </p>

          <h1 id="hero-title" className="text-[2.75rem] font-extrabold leading-[1.04] tracking-tight sm:text-6xl lg:text-[3.9rem] xl:text-[4.5rem]">
            <SplitWords text="Your Global Dream" className="text-white" delay={150} />
            <SplitWords text="Our Commitment" className="gold-shine" delay={500} />
          </h1>

          <p className="rise-in mt-6 max-w-lg text-lg leading-relaxed text-white/80 sm:text-xl" style={{ animationDelay: '900ms' }}>
            Get expert guidance for working in Europe. Your trusted partner for a brighter career abroad.
          </p>

          <div className="rise-in mt-9 flex flex-wrap items-center gap-4" style={{ animationDelay: '1100ms' }}>
            <a
              href="#contact"
              className="btn-shine group relative inline-flex items-center gap-2 overflow-hidden rounded-full bg-gradient-to-r from-[#F4A900] via-[#FFC233] to-[#E39A00] px-8 py-4 text-base font-bold text-navy shadow-[0_18px_40px_-12px_rgba(244,169,0,0.65)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_24px_50px_-12px_rgba(244,169,0,0.8)]"
            >
              Apply Now <ArrowRight className="h-5 w-5 transition-transform group-hover:translate-x-1" />
            </a>
            <button
              onClick={onWatchVideo}
              className="group inline-flex items-center gap-3 rounded-full border border-white/25 bg-white/10 py-2 pl-2 pr-6 text-base font-semibold text-white backdrop-blur-md transition duration-300 hover:-translate-y-1 hover:bg-white/20"
            >
              <span className="pulse-ring relative grid h-11 w-11 place-items-center rounded-full bg-white text-navy transition-transform group-hover:scale-110">
                <Play className="ml-0.5 h-4 w-4 fill-current" />
              </span>
              Watch Video
            </button>
          </div>

          <ul className="rise-in mt-10 flex flex-wrap gap-x-6 gap-y-3 text-sm font-medium text-white/75" style={{ animationDelay: '1300ms' }}>
            {[
              { icon: Briefcase, label: 'Work Abroad' },
              { icon: FileCheck2, label: 'Visa Assistance' },
              { icon: Compass, label: 'Career Guidance' },
            ].map(({ icon: Icon, label }) => (
              <li key={label} className="flex items-center gap-2">
                <Icon className="h-4 w-4 text-gold" /> {label}
              </li>
            ))}
          </ul>
        </div>

        {/* ---------- Journey card composition (no people) ---------- */}
        <div className="relative mx-auto hidden w-full max-w-[440px] lg:block">
          <div className="parallax rise-in" style={{ '--depth': '-10px', animationDelay: '500ms' } as CSSProperties}>
            <div className="absolute -inset-10 -z-10 rounded-full bg-gold/15 blur-3xl" />
            <JourneyCard city={slide.city} country={slide.country} reduced={reduced} />
          </div>

          {/* Floating chip: guidance */}
          <div className="parallax absolute -bottom-8 -right-8" style={{ '--depth': '30px' } as CSSProperties}>
            <div className="soft-float rise-in flex items-center gap-3 rounded-2xl bg-white px-4 py-3 text-navy shadow-2xl [animation-delay:-3s]" style={{ animationDelay: '1400ms' }}>
              <span className="grid h-10 w-10 place-items-center rounded-full bg-sky-soft text-royal">
                <ShieldCheck className="h-5 w-5" />
              </span>
              <span className="text-sm font-bold leading-tight">
                End-to-end
                <span className="block text-xs font-medium text-navy/60">guidance, start to finish</span>
              </span>
            </div>
          </div>
        </div>
      </div>

      {/* ---------- Slide controls ---------- */}
      <div className="container-x absolute inset-x-0 bottom-24 z-10 flex items-end justify-between gap-6 sm:bottom-28">
        <div className="flex w-full max-w-xl gap-3" role="tablist" aria-label="Choose background city" onMouseEnter={() => setPaused(true)} onMouseLeave={() => setPaused(false)}>
          {heroSlides.map((s, i) => (
            <button
              key={s.id}
              role="tab"
              aria-selected={i === active}
              aria-label={`Show ${s.city}`}
              onClick={() => setActive(i)}
              className="group flex-1 text-left"
            >
              <span className="relative block h-[3px] overflow-hidden rounded-full bg-white/20">
                {i === active && (
                  <span
                    key={`p-${active}-${paused}`}
                    className="progress-fill absolute inset-0 rounded-full bg-gradient-to-r from-gold to-[#FFE9A8]"
                    style={{ animationDuration: `${SLIDE_MS}ms`, animationPlayState: paused || reduced ? 'paused' : 'running', transform: reduced ? 'scaleX(1)' : undefined }}
                  />
                )}
                {i < active && <span className="absolute inset-0 rounded-full bg-white/50" />}
              </span>
              <span className={`mt-2 hidden text-[11px] font-semibold uppercase tracking-widest transition-colors sm:block ${i === active ? 'text-white' : 'text-white/45 group-hover:text-white/80'}`}>
                {s.city}
              </span>
            </button>
          ))}
        </div>
        <a href="#services" aria-label="Scroll to services" className="hidden shrink-0 flex-col items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.3em] text-white/60 transition hover:text-white md:flex">
          <span className="flex h-10 w-6 justify-center rounded-full border-2 border-white/40 pt-2">
            <span className="scroll-dot h-2 w-1 rounded-full bg-gold" />
          </span>
          Scroll
        </a>
      </div>

      {/* ---------- Curved gold-accented bottom edge ---------- */}
      <svg className="absolute inset-x-0 bottom-0 h-20 w-full sm:h-28" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <defs>
          <linearGradient id="goldSweep" x1="0" x2="1">
            <stop offset="0" stopColor="#F4A900" />
            <stop offset=".5" stopColor="#FFE9A8" />
            <stop offset="1" stopColor="#F4A900" />
          </linearGradient>
        </defs>
        <path d="M0 40 C 360 120, 1000 120, 1440 20 L1440 120 L0 120 Z" fill="url(#goldSweep)" />
        <path d="M0 58 C 380 130, 1020 125, 1440 40 L1440 120 L0 120 Z" fill="#FFFFFF" />
      </svg>
    </section>
  );
}
