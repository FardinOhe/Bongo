import { Facebook, Linkedin, Mail, MapPin, Phone, Youtube } from 'lucide-react';
import { navItems } from '../data';
import { siteConfig, whatsappLink } from '../config';
import { LogoMark, WhatsAppIcon } from './ui';

export default function Footer() {
  const socials = [
    { href: siteConfig.social.facebook, label: 'Facebook', icon: <Facebook className="h-5 w-5" /> },
    { href: siteConfig.social.youtube, label: 'YouTube', icon: <Youtube className="h-5 w-5" /> },
    { href: siteConfig.social.linkedin, label: 'LinkedIn', icon: <Linkedin className="h-5 w-5" /> },
    { href: whatsappLink(), label: 'WhatsApp', icon: <WhatsAppIcon className="h-5 w-5" /> },
  ].filter((s) => s.href);

  return (
    <footer className="bg-navy text-white">
      <div className="container-x flex flex-col gap-8 py-10 lg:flex-row lg:items-center lg:justify-between">
        <a href="#home" className="flex items-center gap-3">
          <LogoMark className="h-14 w-14 rounded-full shadow-[0_0_22px_rgba(244,169,0,0.3)] ring-1 ring-gold/40" />
          <span>
            <span className="block text-xl font-extrabold">{siteConfig.brand}</span>
            <span className="block text-sm text-white/70">{siteConfig.tagline}</span>
          </span>
        </a>
        <nav aria-label="Footer">
          <ul className="flex flex-wrap gap-x-6 gap-y-2 text-sm font-medium text-white/85">
            {navItems.map((n) => (
              <li key={n.href}><a href={n.href} className="transition hover:text-gold">{n.label}</a></li>
            ))}
          </ul>
        </nav>
        <ul className="flex gap-3">
          {socials.map((s) => (
            <li key={s.label}>
              <a href={s.href} target="_blank" rel="noopener noreferrer" aria-label={s.label}
                className="grid h-11 w-11 place-items-center rounded-full bg-white text-navy transition hover:-translate-y-0.5 hover:bg-gold">
                {s.icon}
              </a>
            </li>
          ))}
        </ul>
      </div>
      <ul className="container-x grid gap-4 border-t border-white/10 py-6 text-sm text-white/85 sm:grid-cols-3">
        <li>
          <a href={`tel:${siteConfig.phoneTel}`} className="flex items-center gap-3 transition hover:text-gold">
            <Phone className="h-4 w-4 shrink-0 text-gold" /> {siteConfig.phoneDisplay}
          </a>
        </li>
        <li>
          <a href={`mailto:${siteConfig.email}`} className="flex items-center gap-3 transition hover:text-gold">
            <Mail className="h-4 w-4 shrink-0 text-gold" /> {siteConfig.email}
          </a>
        </li>
        <li className="flex items-center gap-3">
          <MapPin className="h-4 w-4 shrink-0 text-gold" /> {siteConfig.address}
        </li>
      </ul>
      <div className="container-x flex flex-col gap-2 border-t border-white/10 py-5 text-sm text-white/70 sm:flex-row sm:justify-between">
        <p>© {new Date().getFullYear()} {siteConfig.brand}. All rights reserved.</p>
        <p className="font-semibold italic text-gold">Dream Bigger. Go Global.</p>
      </div>
      <p className="container-x pb-5 text-[11px] text-white/45">
        Photos: Unsplash.
      </p>
    </footer>
  );
}
