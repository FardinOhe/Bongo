/**
 * Site-wide configuration.
 * Everything marked REPLACE is a placeholder — update it before going live.
 */
export const siteConfig = {
  brand: 'Bongo Overseas',
  logo: '/images/bongo-overseas-logo-256.png',
  tagline: 'Your Global Career Partner',

  /** WhatsApp number in international format, digits only (country code first, no + or spaces). */
  whatsappNumber: '8801735908950',
  /** Phone number as shown on the site, and as a tel: link. */
  phoneDisplay: '01735-908950',
  phoneTel: '+8801735908950',
  /** Public enquiry email. */
  email: 'info@bongooverseas.com',
  /** Office address. */
  address: 'Link Road, Badda, Dhaka, Bangladesh',

  /** REPLACE: optional YouTube embed URL, e.g. https://www.youtube-nocookie.com/embed/VIDEO_ID. Leave empty to show a "coming soon" message. */
  introVideoUrl: '',

  /** REPLACE: social profile URLs (e.g. https://facebook.com/yourpage). Empty strings are hidden. */
  social: {
    facebook: '',
    youtube: '',
    linkedin: '',
  },
} as const;

export function whatsappLink(message = 'Hello Bongo Overseas, I would like to know more about working in Europe.') {
  return `https://wa.me/${siteConfig.whatsappNumber}?text=${encodeURIComponent(message)}`;
}

/** Builds an optimised Unsplash URL (auto WebP/AVIF, cropped, compressed). */
export function img(id: string, w: number, h?: number, q = 72) {
  if (id.startsWith('/')) return id; // local file in /public
  return `https://images.unsplash.com/${id}?auto=format&fit=crop&w=${w}${h ? `&h=${h}` : ''}&q=${q}`;
}

export function srcSet(id: string, widths: number[], ratio?: number) {
  if (id.startsWith('/')) return undefined;
  return widths.map((w) => `${img(id, w, ratio ? Math.round(w * ratio) : undefined)} ${w}w`).join(', ');
}
