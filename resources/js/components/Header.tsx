import { useEffect, useRef, useState } from 'react';
import { ChevronDown, Globe2, Menu, X } from 'lucide-react';
import { destinations, navItems, type Destination } from '../data';
import { siteConfig, whatsappLink } from '../config';
import { Flag, LogoMark, WhatsAppIcon } from './ui';

type Props = { onSelectDestination: (d: Destination) => void };

export default function Header({ onSelectDestination }: Props) {
  const [scrolled, setScrolled] = useState(false);
  const [mobileOpen, setMobileOpen] = useState(false);
  const [dropOpen, setDropOpen] = useState(false);
  const [mobileDropOpen, setMobileDropOpen] = useState(false);
  const [active, setActive] = useState('#home');
  const dropRef = useRef<HTMLLIElement>(null);

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 24);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  // Active-section highlighting
  useEffect(() => {
    const sections = navItems.map((n) => document.querySelector(n.href)).filter(Boolean) as Element[];
    const io = new IntersectionObserver(
      (entries) => entries.forEach((e) => e.isIntersecting && setActive(`#${e.target.id}`)),
      { rootMargin: '-45% 0px -50% 0px' },
    );
    sections.forEach((s) => io.observe(s));
    return () => io.disconnect();
  }, []);

  // Close dropdown on outside click / Escape
  useEffect(() => {
    const onDoc = (e: MouseEvent) => dropRef.current && !dropRef.current.contains(e.target as Node) && setDropOpen(false);
    const onKey = (e: KeyboardEvent) => {
      if (e.key === 'Escape') {
        setDropOpen(false);
        setMobileOpen(false);
      }
    };
    document.addEventListener('mousedown', onDoc);
    document.addEventListener('keydown', onKey);
    return () => {
      document.removeEventListener('mousedown', onDoc);
      document.removeEventListener('keydown', onKey);
    };
  }, []);

  useEffect(() => {
    document.body.style.overflow = mobileOpen ? 'hidden' : '';
  }, [mobileOpen]);

  const pick = (d: Destination) => {
    setDropOpen(false);
    setMobileOpen(false);
    onSelectDestination(d);
  };

  // Over the dark hero (top of page) the header uses light text
  const onDark = !scrolled && !mobileOpen;

  const linkCls = (href: string) =>
    `rounded-full px-3.5 py-2 text-sm font-medium transition-colors ${
      active === href
        ? onDark
          ? 'bg-white/15 text-white ring-1 ring-white/25 backdrop-blur'
          : 'bg-navy text-white shadow'
        : onDark
          ? 'text-white/85 hover:text-gold'
          : 'text-navy hover:text-royal'
    }`;

  return (
    <header
      className={`fixed inset-x-0 top-0 z-50 transition-all duration-300 ${
        scrolled ? 'bg-white/90 py-2 shadow-card backdrop-blur-md' : 'bg-transparent py-4'
      }`}
    >
      <div className="container-x flex items-center justify-between gap-4">
        <a href="#home" className="flex items-center gap-2" aria-label={`${siteConfig.brand} – home`}>
          <LogoMark className="h-12 w-12 rounded-full shadow-[0_0_22px_rgba(244,169,0,0.35)] ring-1 ring-gold/40" />
          <span className="leading-tight">
            <span className={`block text-[17px] font-extrabold tracking-tight transition-colors ${onDark ? 'text-white' : 'text-navy'}`}>{siteConfig.brand}</span>
            <span className={`block text-[11px] font-medium transition-colors ${onDark ? 'text-gold' : 'text-royal'}`}>{siteConfig.tagline}</span>
          </span>
        </a>

        <nav aria-label="Main" className="hidden lg:block">
          <ul className="flex items-center gap-1">
            {navItems.map((item) =>
              item.label === 'Destinations' ? (
                <li key={item.href} className="relative" ref={dropRef} onMouseEnter={() => setDropOpen(true)} onMouseLeave={() => setDropOpen(false)}>
                  <button
                    className={`${linkCls(item.href)} inline-flex items-center gap-1`}
                    aria-haspopup="true"
                    aria-expanded={dropOpen}
                    onClick={() => setDropOpen((v) => !v)}
                  >
                    Destinations <ChevronDown className={`h-4 w-4 transition-transform ${dropOpen ? 'rotate-180' : ''}`} />
                  </button>
                  <div
                    className={`absolute left-1/2 top-full w-64 -translate-x-1/2 pt-3 transition-all duration-200 ${
                      dropOpen ? 'visible translate-y-0 opacity-100' : 'invisible -translate-y-2 opacity-0'
                    }`}
                  >
                    <ul className="rounded-2xl border border-navy/5 bg-white p-2 shadow-lift">
                      {destinations.map((d) => (
                        <li key={d.id}>
                          <button
                            onClick={() => pick(d)}
                            className="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-medium text-navy transition hover:bg-sky-soft"
                          >
                            <Flag code={d.flag} className="h-6 w-6" /> {d.name}
                          </button>
                        </li>
                      ))}
                      <li className="mt-1 border-t border-navy/5 pt-1">
                        <a
                          href="#destinations"
                          onClick={() => setDropOpen(false)}
                          className="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-royal transition hover:bg-sky-soft"
                        >
                          <Globe2 className="h-5 w-5" /> All destinations
                        </a>
                      </li>
                    </ul>
                  </div>
                </li>
              ) : (
                <li key={item.href}>
                  <a href={item.href} className={linkCls(item.href)} aria-current={active === item.href ? 'page' : undefined}>
                    {item.label}
                  </a>
                </li>
              ),
            )}
          </ul>
        </nav>

        <div className="flex items-center gap-2">
          <a
            href={whatsappLink()}
            target="_blank"
            rel="noopener noreferrer"
            className="hidden items-center gap-2 rounded-full border border-[#25D366]/40 bg-white px-4 py-2 text-sm font-semibold text-navy shadow-sm transition hover:-translate-y-0.5 hover:shadow-card sm:inline-flex"
          >
            <span className="grid h-7 w-7 place-items-center rounded-full bg-[#25D366] text-white">
              <WhatsAppIcon className="h-4 w-4" />
            </span>
            Chat on WhatsApp
          </a>
          <button
            className={`grid h-11 w-11 place-items-center rounded-full text-white transition-colors lg:hidden ${onDark ? 'bg-white/15 ring-1 ring-white/30 backdrop-blur' : 'bg-navy'}`}
            aria-label={mobileOpen ? 'Close menu' : 'Open menu'}
            aria-expanded={mobileOpen}
            aria-controls="mobile-menu"
            onClick={() => setMobileOpen((v) => !v)}
          >
            {mobileOpen ? <X className="h-5 w-5" /> : <Menu className="h-5 w-5" />}
          </button>
        </div>
      </div>

      {/* Mobile menu */}
      <div
        id="mobile-menu"
        className={`fixed inset-x-0 bottom-0 top-[72px] z-40 bg-white transition-all duration-300 lg:hidden ${
          mobileOpen ? 'visible opacity-100' : 'invisible opacity-0'
        }`}
      >
        <nav aria-label="Mobile" className="container-x h-full overflow-y-auto pb-10 pt-4">
          <ul className="space-y-1">
            {navItems.map((item) =>
              item.label === 'Destinations' ? (
                <li key={item.href}>
                  <button
                    className="flex w-full items-center justify-between rounded-xl px-4 py-3.5 text-left text-lg font-semibold text-navy hover:bg-sky-soft"
                    aria-expanded={mobileDropOpen}
                    onClick={() => setMobileDropOpen((v) => !v)}
                  >
                    Destinations <ChevronDown className={`h-5 w-5 transition-transform ${mobileDropOpen ? 'rotate-180' : ''}`} />
                  </button>
                  {mobileDropOpen && (
                    <ul className="ml-4 border-l-2 border-gold/60 pl-2">
                      {destinations.map((d) => (
                        <li key={d.id}>
                          <button onClick={() => pick(d)} className="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left font-medium text-navy hover:bg-sky-soft">
                            <Flag code={d.flag} /> {d.name}
                          </button>
                        </li>
                      ))}
                      <li>
                        <a href="#destinations" onClick={() => setMobileOpen(false)} className="flex items-center gap-3 rounded-xl px-3 py-3 font-semibold text-royal">
                          <Globe2 className="h-5 w-5" /> All destinations
                        </a>
                      </li>
                    </ul>
                  )}
                </li>
              ) : (
                <li key={item.href}>
                  <a
                    href={item.href}
                    onClick={() => setMobileOpen(false)}
                    className={`block rounded-xl px-4 py-3.5 text-lg font-semibold ${active === item.href ? 'bg-navy text-white' : 'text-navy hover:bg-sky-soft'}`}
                  >
                    {item.label}
                  </a>
                </li>
              ),
            )}
          </ul>
          <a
            href={whatsappLink()}
            target="_blank"
            rel="noopener noreferrer"
            className="mt-6 flex items-center justify-center gap-2 rounded-full bg-[#25D366] px-6 py-3.5 font-semibold text-white"
          >
            <WhatsAppIcon /> Chat on WhatsApp
          </a>
        </nav>
      </div>
    </header>
  );
}
