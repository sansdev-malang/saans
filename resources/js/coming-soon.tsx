import React from "react"
import { createRoot } from "react-dom/client"
import EdgeBlurMarqueeHero, { type EdgeBlurMarqueeImage } from "@/components/ui/edge-blur-marquee-hero"

interface SocialLink {
  platform: "instagram" | "facebook" | "youtube" | "tiktok" | "whatsapp" | "threads" | "website"
  label: string
  url: string
}

interface MapsLink {
  label: string
  url: string
}

interface ComingSoonConfig {
  badgeText: string
  title: string
  subtitle: string
  shaderPalette: "aurora" | "nebula" | "ember"
  siteName: string
  siteTitle: string
  logoUrl: string
  logoBg?: "white" | "dark" | "glass" | "transparent"
  images: EdgeBlurMarqueeImage[]
  socialLinks?: SocialLink[]
  mapsLinks?: MapsLink[]
}

const PALETTE_THEMES: Record<
  ComingSoonConfig["shaderPalette"],
  {
    background: string
    backdropColor: string
    headlineColor: string
    subheadlineColor: string
    badgeBg: string
    badgeBorder: string
    badgeDot: string
    pillBg: string
  }
> = {
  aurora: {
    background: "#050B09",
    backdropColor: "#06100D",
    headlineColor: "#F4FBF8",
    subheadlineColor: "#B7CFC6",
    badgeBg: "rgba(16, 185, 129, 0.14)",
    badgeBorder: "rgba(52, 211, 153, 0.35)",
    badgeDot: "#34D399",
    pillBg: "rgba(255, 255, 255, 0.08)",
  },
  nebula: {
    background: "#070612",
    backdropColor: "#090718",
    headlineColor: "#F5F3FF",
    subheadlineColor: "#C4B5FD",
    badgeBg: "rgba(139, 92, 246, 0.16)",
    badgeBorder: "rgba(167, 139, 250, 0.35)",
    badgeDot: "#A78BFA",
    pillBg: "rgba(255, 255, 255, 0.08)",
  },
  ember: {
    background: "#0F0805",
    backdropColor: "#140B06",
    headlineColor: "#FFFBEB",
    subheadlineColor: "#FDE68A",
    badgeBg: "rgba(245, 158, 11, 0.16)",
    badgeBorder: "rgba(251, 191, 36, 0.35)",
    badgeDot: "#FBBF24",
    pillBg: "rgba(255, 255, 255, 0.08)",
  },
}

function SocialIcon({ platform }: { platform: SocialLink["platform"] }) {
  switch (platform) {
    case "instagram":
      return (
        <svg className="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8">
          <rect x="3" y="3" width="18" height="18" rx="5" />
          <circle cx="12" cy="12" r="4" />
          <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
        </svg>
      )
    case "facebook":
      return (
        <svg className="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor">
          <path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.5 1.6-1.5h1.6V5c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1V11H7.5v3h2.8v8h3.2z" />
        </svg>
      )
    case "youtube":
      return (
        <svg className="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor">
          <path d="M21.6 7.2a2.8 2.8 0 0 0-2-2C17.8 4.7 12 4.7 12 4.7s-5.8 0-7.6.5a2.8 2.8 0 0 0-2 2C1.9 9 1.9 12 1.9 12s0 3 .5 4.8a2.8 2.8 0 0 0 2 2c1.8.5 7.6.5 7.6.5s5.8 0 7.6-.5a2.8 2.8 0 0 0 2-2c.5-1.8.5-4.8.5-4.8s0-3-.5-4.8zM10 15.2V8.8l5.4 3.2L10 15.2z" />
        </svg>
      )
    case "tiktok":
      return (
        <svg className="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor">
          <path d="M16.6 5.8A4.6 4.6 0 0 0 19.5 7v3a7.5 7.5 0 0 1-3-.7v5.5a5.5 5.5 0 1 1-4.8-5.5v3.1a2.5 2.5 0 1 0 1.8 2.4V3h3a4.6 4.6 0 0 0 .1 2.8z" />
        </svg>
      )
    case "whatsapp":
      return (
        <svg className="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8">
          <path strokeLinecap="round" strokeLinejoin="round" d="M20 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-4.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
        </svg>
      )
    case "threads":
      return (
        <svg className="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor">
          <path d="M16.7 11.4c-.1-.1-.2-.1-.3-.2-.2-3-1.8-4.7-4.6-4.7-1.7 0-3.1.7-3.9 2l1.6 1.1c.6-.9 1.4-1.3 2.3-1.3 1.3 0 2.2.7 2.5 2-.8-.2-1.7-.3-2.6-.2-2.6.1-4.3 1.5-4.2 3.7.1 1.9 1.6 3.3 3.7 3.3 1.7 0 3.1-.8 3.8-2.2.4-.7.6-1.5.7-2.5.9.5 1.4 1.3 1.4 2.4 0 2.1-1.9 3.7-4.5 3.7-3.1 0-5.4-2.2-5.4-5.7 0-3.5 2.3-5.8 5.4-5.8 2.2 0 4 1 4.9 2.7l1.7-.9C18.3 5.5 15.8 4 12.7 4 8.3 4 5.1 7.2 5.1 12c0 4.7 3.2 7.9 7.6 7.9 3.8 0 6.5-2.4 6.5-5.7 0-1.9-.9-3.3-2.5-3.8zm-4.9 3.8c-1 0-1.9-.6-1.9-1.5 0-.9.8-1.6 2.2-1.7.7 0 1.4 0 2 .2-.2 1.9-1.1 3-2.3 3z" />
        </svg>
      )
    default:
      return (
        <svg className="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8">
          <circle cx="12" cy="12" r="9" />
          <path d="M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18" />
        </svg>
      )
  }
}

function ComingSoonApp({ config }: { config: ComingSoonConfig }) {
  const theme = PALETTE_THEMES[config.shaderPalette] ?? PALETTE_THEMES.aurora
  const logoBgClasses: Record<NonNullable<ComingSoonConfig["logoBg"]>, string> = {
    white: "border border-white/25 bg-white/95 p-1 shadow-lg",
    dark: "border border-emerald-400/25 bg-emerald-950/95 p-1 shadow-lg",
    glass: "border border-white/25 bg-white/15 p-1 backdrop-blur-md shadow-lg",
    transparent: "bg-transparent p-0",
  }
  const logoClass = logoBgClasses[config.logoBg ?? "white"] ?? logoBgClasses.white

  return (
    <div className="relative h-screen min-h-[640px] w-full overflow-hidden">
      <EdgeBlurMarqueeHero
        images={config.images}
        rows={3}
        speed={32}
        respectReducedMotion={false}
        draggable
        hoverPause={false}
        cardWidth={340}
        cardHeight={250}
        phoneCardWidth={165}
        phoneCardHeight={125}
        cardGap={26}
        rowGap={26}
        radius={22}
        sharp={48}
        curve={90}
        depth={70}
        blur={18}
        stretch={140}
        smear={55}
        rainbow={75}
        wobble={20}
        backdrop
        backdropShape="oval"
        backdropWidth={62}
        backdropHeight={68}
        backdropSoftness={28}
        backdropOpacity={88}
        backdropBlur={14}
        background={theme.background}
        backdropColor={theme.backdropColor}
        headlineColor={theme.headlineColor}
        subheadlineColor={theme.subheadlineColor}
        contentWidth={720}
      >
        <div className="flex flex-col items-center text-center">
          <div className="mb-5 inline-flex items-center gap-3">
            <img
              src={config.logoUrl}
              alt={config.siteName}
              className={`h-11 w-11 rounded-full object-contain ${logoClass}`}
            />
            <div className="text-left">
              <span
                className="block text-xl leading-none tracking-wide text-white"
                style={{ fontFamily: "'WeghorstItalic', sans-serif" }}
              >
                {config.siteName}
              </span>
              <span className="mt-0.5 block text-[11px] text-white/70">Sekolah Alam Anak Saleh</span>
            </div>
          </div>

          <div
            className="mb-5 inline-flex items-center gap-2 rounded-full border px-4 py-1.5 text-xs font-semibold tracking-wider uppercase text-white backdrop-blur-md shadow-lg"
            style={{ background: theme.badgeBg, borderColor: theme.badgeBorder }}
          >
            <span className="relative flex h-2 w-2">
              <span
                className="absolute inline-flex h-full w-full animate-ping rounded-full opacity-75"
                style={{ backgroundColor: theme.badgeDot }}
              />
              <span
                className="relative inline-flex h-2 w-2 rounded-full"
                style={{ backgroundColor: theme.badgeDot }}
              />
            </span>
            <span>{config.badgeText}</span>
          </div>

          <h1
            className="m-0 text-3xl font-bold tracking-tight text-balance sm:text-5xl lg:text-[54px] leading-[1.12]"
            style={{ color: theme.headlineColor }}
          >
            {config.title}
          </h1>

          {config.subtitle ? (
            <p
              className="mx-auto mt-5 max-w-2xl text-sm leading-relaxed text-pretty sm:text-base"
              style={{ color: theme.subheadlineColor }}
            >
              {config.subtitle}
            </p>
          ) : null}

          {config.socialLinks && config.socialLinks.length > 0 && (
            <div className="mt-8 flex flex-wrap items-center justify-center gap-2.5">
              {config.socialLinks.map((social, idx) => (
                <a
                  key={`${social.platform}-${idx}`}
                  href={social.url}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center gap-2 rounded-full border border-white/20 px-4 py-2 text-xs font-semibold text-white backdrop-blur-md transition hover:-translate-y-0.5 hover:border-white/45 hover:bg-white/15"
                  style={{ background: theme.pillBg }}
                >
                  <SocialIcon platform={social.platform} />
                  <span>{social.label}</span>
                </a>
              ))}
            </div>
          )}

          {config.mapsLinks && config.mapsLinks.length > 0 && (
            <div
              className={`flex flex-wrap items-center justify-center gap-2.5 ${
                config.socialLinks && config.socialLinks.length > 0 ? "mt-3.5" : "mt-8"
              }`}
            >
              {config.mapsLinks.map((map, idx) => (
                <a
                  key={`map-${idx}`}
                  href={map.url}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-xs font-semibold text-white backdrop-blur-md transition hover:-translate-y-0.5 hover:brightness-110"
                  style={{ background: theme.badgeBg, borderColor: theme.badgeBorder }}
                >
                  <svg className="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path strokeLinecap="round" strokeLinejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                  <span>{map.label}</span>
                </a>
              ))}
            </div>
          )}
        </div>
      </EdgeBlurMarqueeHero>
    </div>
  )
}

const mountEl = document.getElementById("coming-soon-root")
if (mountEl) {
  const raw = mountEl.dataset.config
  if (raw) {
    const config = JSON.parse(raw) as ComingSoonConfig
    createRoot(mountEl).render(
      <React.StrictMode>
        <ComingSoonApp config={config} />
      </React.StrictMode>
    )
  }
}
