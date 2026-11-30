import { ArrowUpRight } from 'lucide-react';
import { services, type Service } from '../data';
import { SectionHeading } from './ui';

export default function Services({ onOpen }: { onOpen: (s: Service) => void }) {
  return (
    <section id="services" aria-labelledby="services-title" className="relative bg-white py-16 sm:py-20">
      <div className="container-x">
        <SectionHeading id="services-title" title="Our Services" subtitle="Comprehensive support for your international journey" />
        <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
          {services.map((s, i) => {
            const Icon = s.icon;
            return (
              <button
                key={s.id}
                onClick={() => onOpen(s)}
                style={{ transitionDelay: `${i * 80}ms` }}
                className="reveal group relative overflow-hidden rounded-3xl border border-navy/5 bg-white p-7 text-center shadow-card transition-all duration-300 hover:-translate-y-2 hover:shadow-lift"
                aria-label={`${s.title} – learn more`}
              >
                <span className="absolute inset-x-0 top-0 h-1 origin-left scale-x-0 bg-gradient-to-r from-gold to-royal transition-transform duration-500 group-hover:scale-x-100" />
                <span className="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-sky-soft text-navy transition-all duration-300 group-hover:rotate-[-6deg] group-hover:bg-navy group-hover:text-gold">
                  <Icon className="h-8 w-8" strokeWidth={1.8} />
                </span>
                <h3 className="mt-5 text-lg font-bold text-navy">{s.title}</h3>
                <p className="mt-2 text-sm leading-relaxed text-navy/65">{s.text}</p>
                <span className="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-royal opacity-80 transition group-hover:opacity-100">
                  Learn more <ArrowUpRight className="h-4 w-4 transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5" />
                </span>
              </button>
            );
          })}
        </div>
      </div>
    </section>
  );
}
