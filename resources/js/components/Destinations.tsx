import { ArrowRight, Briefcase } from 'lucide-react';
import { destinations, type Destination } from '../data';
import { img, srcSet } from '../config';
import { Flag, SectionHeading, SmartImage } from './ui';

type Props = { onOpen: (d: Destination) => void };

export default function Destinations({ onOpen }: Props) {
  return (
    <section id="destinations" aria-labelledby="dest-title" className="bg-gradient-to-b from-white via-sky-soft/60 to-white py-16 sm:py-20">
      <div className="container-x">
        <SectionHeading id="dest-title" title="Our Destinations" subtitle="Five countries where we help you find work" />
        <ul className="grid grid-cols-2 gap-4 sm:gap-5 md:grid-cols-3 lg:grid-cols-5">
          {destinations.map((d, i) => (
            <li key={d.id} className={`reveal ${i === destinations.length - 1 ? 'col-span-2 md:col-span-1' : ''}`} style={{ transitionDelay: `${i * 70}ms` }}>
              <button
                onClick={() => onOpen(d)}
                className={`group relative block w-full overflow-hidden rounded-3xl text-left shadow-card transition-all duration-300 hover:-translate-y-1.5 hover:shadow-lift ${
                  i === destinations.length - 1 ? 'aspect-[16/9] md:aspect-[4/5]' : 'aspect-[4/5]'
                }`}
                aria-label={`Explore jobs in ${d.name}`}
              >
                <SmartImage
                  wrapperClassName="absolute inset-0"
                  src={img(d.imageId, 480, 600)}
                  srcSet={srcSet(d.imageId, [320, 480, 720], 1.25)}
                  sizes="(min-width:1024px) 20vw, (min-width:768px) 33vw, 50vw"
                  alt={d.alt}
                  loading="lazy"
                  decoding="async"
                  className="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110"
                />
                <span className="absolute inset-0 bg-gradient-to-t from-navy-900/95 via-navy-900/30 to-transparent" />
                <span className="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-bold text-navy shadow backdrop-blur">
                  <Briefcase className="h-3.5 w-3.5 text-royal" />
                  {d.jobs.length ? `${d.jobs.length} job sector${d.jobs.length > 1 ? 's' : ''}` : 'New openings'}
                </span>
                <span className="absolute inset-x-0 bottom-0 p-4">
                  <span className="flex items-center gap-2.5">
                    <Flag code={d.flag} className="h-7 w-7" />
                    <span className="text-lg font-bold text-white">{d.name}</span>
                  </span>
                  <span className="mt-1.5 block text-xs text-white/70">{d.facts.capital} · {d.facts.currency.replace(/ \(.*\)/, '')}</span>
                  <span className="mt-2 flex items-center gap-1 text-sm font-semibold text-gold">
                    Explore jobs <ArrowRight className="h-4 w-4 transition-transform group-hover:translate-x-1" />
                  </span>
                </span>
              </button>
            </li>
          ))}
        </ul>
      </div>
    </section>
  );
}
