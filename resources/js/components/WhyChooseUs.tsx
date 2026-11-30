import { ArrowRight, CheckCircle2 } from 'lucide-react';
import { IMAGES, reasons } from '../data';
import { img, srcSet } from '../config';
import { PlaneArt } from './Hero';
import { SmartImage } from './ui';

export default function WhyChooseUs() {
  return (
    <section id="about" aria-labelledby="why-title" className="bg-white py-12 sm:py-16">
      <div className="container-x">
        <div className="reveal relative grid overflow-hidden rounded-[2rem] bg-gradient-to-r from-white via-sky-soft to-[#DCEBFF] shadow-card lg:grid-cols-[1fr_1.05fr_.95fr]">
          <div className="relative min-h-[240px] lg:min-h-full">
            <SmartImage
              wrapperClassName="absolute inset-0"
              src={img(IMAGES.whyCity, 800, 600)}
              srcSet={srcSet(IMAGES.whyCity, [480, 800, 1100], 0.75)}
              sizes="(min-width:1024px) 34vw, 100vw"
              alt="Historic European old town and bridge across a river at sunset"
              loading="lazy"
              decoding="async"
              className="h-full w-full object-cover"
            />
            <span className="absolute inset-0 bg-gradient-to-t from-sky-soft via-transparent to-transparent lg:bg-gradient-to-r lg:from-transparent lg:via-transparent lg:to-sky-soft" />
          </div>

          <div className="relative p-7 sm:p-10">
            <h2 id="why-title" className="text-2xl font-extrabold text-navy sm:text-3xl">
              Why Choose Us?
            </h2>
            <p className="mt-2 text-sm text-navy/65">Honest advice and dedicated support from first consultation to departure.</p>
            <ul className="mt-6 space-y-3.5">
              {reasons.map((r) => (
                <li key={r} className="flex items-center gap-3 font-semibold text-navy">
                  <CheckCircle2 className="h-5 w-5 shrink-0 fill-navy text-white" /> {r}
                </li>
              ))}
            </ul>
          </div>

          <div id="cta" className="relative flex flex-col justify-center border-t border-navy/10 p-7 sm:p-10 lg:border-l lg:border-t-0">
            <PlaneArt className="pointer-events-none absolute right-4 top-4 w-28 -rotate-12 animate-fly opacity-90 [&_path:first-of-type]:stroke-royal/40 [&_g_path:first-child]:fill-royal" />
            <h2 className="max-w-xs text-2xl font-extrabold leading-tight text-navy sm:text-[1.7rem]">Let’s Start Your Global Journey Today!</h2>
            <div className="mt-6">
              <a href="#contact" className="btn-primary px-7 py-3.5">
                Contact Us <ArrowRight className="h-4 w-4" />
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
