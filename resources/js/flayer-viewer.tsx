import React, { useEffect, useRef, useState } from "react"
import { createRoot } from "react-dom/client"
import * as pdfjsLib from "pdfjs-dist"
import PdfWorker from "pdfjs-dist/build/pdf.worker.min.mjs?worker"
import { PageFlip } from "page-flip"

pdfjsLib.GlobalWorkerOptions.workerPort = new PdfWorker()

interface FlayerViewerConfig {
  title: string
  description?: string | null
  pdfUrl: string
  publishedAt?: string | null
}

function FlayerFlipbookApp({ config }: { config: FlayerViewerConfig }) {
  const wrapperRef = useRef<HTMLDivElement>(null)
  const bookRef = useRef<HTMLDivElement>(null)
  const flipRef = useRef<PageFlip | null>(null)

  const [loading, setLoading] = useState(true)
  const [progress, setProgress] = useState({ current: 0, total: 0 })
  const [error, setError] = useState<string | null>(null)
  const [currentPage, setCurrentPage] = useState(1)
  const [totalPages, setTotalPages] = useState(0)
  const [zoom, setZoom] = useState(1)
  const [isFullscreen, setIsFullscreen] = useState(false)

  useEffect(() => {
    let cancelled = false
    let pageFlipInstance: PageFlip | null = null

    async function loadPdf() {
      try {
        setLoading(true)
        setError(null)

        const pdf = await pdfjsLib.getDocument({ url: config.pdfUrl }).promise
        if (cancelled) return

        const numPages = pdf.numPages
        setTotalPages(numPages)
        setProgress({ current: 0, total: numPages })

        const firstPage = await pdf.getPage(1)
        const baseViewport = firstPage.getViewport({ scale: 1 })
        const aspect = baseViewport.width / Math.max(baseViewport.height, 1)

        const pageWidth = 520
        const pageHeight = Math.round(pageWidth / aspect)

        const pageElements: HTMLElement[] = []

        for (let i = 1; i <= numPages; i++) {
          if (cancelled) return
          const page = i === 1 ? firstPage : await pdf.getPage(i)
          const viewport = page.getViewport({ scale: 2 })

          const canvas = document.createElement("canvas")
          canvas.width = Math.floor(viewport.width)
          canvas.height = Math.floor(viewport.height)
          const ctx = canvas.getContext("2d")

          if (ctx) {
            await page.render({ canvasContext: ctx, viewport, canvas }).promise
          }

          const pageDiv = document.createElement("div")
          pageDiv.className = "flayer-page bg-white shadow-inner overflow-hidden select-none"
          if (i === 1 || i === numPages) {
            pageDiv.setAttribute("data-density", "hard")
          }

          const img = document.createElement("img")
          img.src = canvas.toDataURL("image/jpeg", 0.92)
          img.alt = `Halaman ${i}`
          img.draggable = false
          img.className = "h-full w-full object-contain bg-white pointer-events-none"

          const numBadge = document.createElement("span")
          numBadge.textContent = String(i)
          numBadge.className =
            "absolute bottom-2 right-3 rounded bg-black/45 px-1.5 py-0.5 text-[10px] font-medium text-white/90"

          pageDiv.appendChild(img)
          pageDiv.appendChild(numBadge)
          pageElements.push(pageDiv)

          setProgress({ current: i, total: numPages })
        }

        if (cancelled || !bookRef.current) return

        bookRef.current.innerHTML = ""
        pageElements.forEach((el) => bookRef.current?.appendChild(el))

        pageFlipInstance = new PageFlip(bookRef.current, {
          width: pageWidth,
          height: pageHeight,
          size: "stretch",
          minWidth: 260,
          maxWidth: 760,
          minHeight: 320,
          maxHeight: 1100,
          maxShadowOpacity: 0.45,
          showCover: true,
          mobileScrollSupport: true,
          usePortrait: true,
          flippingTime: 750,
          drawShadow: true,
        })

        pageFlipInstance.loadFromHTML(bookRef.current.querySelectorAll(".flayer-page"))
        pageFlipInstance.on("flip", (e: { data?: unknown }) => {
          const idx = typeof e.data === "number" ? e.data : 0
          setCurrentPage(idx + 1)
        })

        flipRef.current = pageFlipInstance
        setLoading(false)
      } catch (err) {
        if (!cancelled) {
          console.error("[FlayerViewer]", err)
          const detail = err instanceof Error ? err.message : String(err)
          setError(`Gagal memuat dokumen PDF (${detail}). Anda tetap dapat mengunduh file PDF melalui tombol di atas.`)
          setLoading(false)
        }
      }
    }

    loadPdf()

    return () => {
      cancelled = true
      if (pageFlipInstance) {
        try {
          pageFlipInstance.destroy()
        } catch {
          // ignore cleanup errors
        }
      }
      flipRef.current = null
    }
  }, [config.pdfUrl])

  useEffect(() => {
    const onKey = (e: KeyboardEvent) => {
      if (e.key === "ArrowLeft") flipRef.current?.flipPrev()
      if (e.key === "ArrowRight") flipRef.current?.flipNext()
    }
    window.addEventListener("keydown", onKey)
    return () => window.removeEventListener("keydown", onKey)
  }, [])

  useEffect(() => {
    const onFs = () => setIsFullscreen(Boolean(document.fullscreenElement))
    document.addEventListener("fullscreenchange", onFs)
    return () => document.removeEventListener("fullscreenchange", onFs)
  }, [])

  const toggleFullscreen = async () => {
    const el = wrapperRef.current
    if (!el) return
    if (!document.fullscreenElement) {
      await el.requestFullscreen?.()
    } else {
      await document.exitFullscreen?.()
    }
  }

  const pct = progress.total > 0 ? Math.round((progress.current / progress.total) * 100) : 0

  return (
    <div
      ref={wrapperRef}
      className="flex flex-col rounded-2xl border border-zinc-800 bg-zinc-950 text-white shadow-2xl overflow-hidden"
    >
      {/* Toolbar */}
      <div className="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 bg-zinc-900/90 px-4 py-3 backdrop-blur-md">
        <div className="flex items-center gap-2">
          <button
            type="button"
            onClick={() => flipRef.current?.flipPrev()}
            disabled={loading || currentPage <= 1}
            className="inline-flex h-8 items-center gap-1 rounded-lg border border-white/15 bg-white/5 px-3 text-xs font-semibold text-white transition hover:bg-white/15 disabled:opacity-40 cursor-pointer"
          >
            <svg className="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
              <path strokeLinecap="round" strokeLinejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Sebelumnya</span>
          </button>

          <span className="px-2 text-xs font-medium text-zinc-300 tabular-nums">
            {totalPages > 0 ? `Hal. ${currentPage} / ${totalPages}` : "Memuat..."}
          </span>

          <button
            type="button"
            onClick={() => flipRef.current?.flipNext()}
            disabled={loading || currentPage >= totalPages}
            className="inline-flex h-8 items-center gap-1 rounded-lg border border-white/15 bg-white/5 px-3 text-xs font-semibold text-white transition hover:bg-white/15 disabled:opacity-40 cursor-pointer"
          >
            <span>Berikutnya</span>
            <svg className="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
              <path strokeLinecap="round" strokeLinejoin="round" d="M9 5l7 7-7 7" />
            </svg>
          </button>
        </div>

        <div className="flex items-center gap-2">
          <div className="hidden sm:inline-flex items-center rounded-lg border border-white/15 bg-white/5">
            <button
              type="button"
              onClick={() => setZoom((z) => Math.max(0.75, +(z - 0.15).toFixed(2)))}
              className="px-2.5 py-1.5 text-xs font-bold text-zinc-200 hover:text-white cursor-pointer"
              title="Perkecil"
            >
              −
            </button>
            <span className="px-2 text-[11px] font-medium text-zinc-300 tabular-nums">{Math.round(zoom * 100)}%</span>
            <button
              type="button"
              onClick={() => setZoom((z) => Math.min(1.6, +(z + 0.15).toFixed(2)))}
              className="px-2.5 py-1.5 text-xs font-bold text-zinc-200 hover:text-white cursor-pointer"
              title="Perbesar"
            >
              +
            </button>
          </div>

          <button
            type="button"
            onClick={toggleFullscreen}
            className="inline-flex h-8 items-center gap-1.5 rounded-lg border border-white/15 bg-white/5 px-3 text-xs font-semibold text-white transition hover:bg-white/15 cursor-pointer"
          >
            <span>{isFullscreen ? "Keluar Layar Penuh" : "Layar Penuh"}</span>
          </button>

          <a
            href={config.pdfUrl}
            download
            className="inline-flex h-8 items-center gap-1.5 rounded-lg bg-emerald-500 px-3 text-xs font-semibold text-zinc-950 transition hover:bg-emerald-400"
          >
            <span>Unduh PDF</span>
          </a>
        </div>
      </div>

      {/* Stage */}
      <div className="relative flex min-h-[540px] flex-1 items-center justify-center overflow-auto bg-[radial-gradient(circle_at_center,_#18181b_0%,_#09090b_100%)] p-4 sm:p-8">
        {loading && (
          <div className="absolute inset-0 z-20 flex flex-col items-center justify-center bg-zinc-950/90 px-6 text-center">
            <div className="h-8 w-8 animate-spin rounded-full border-2 border-emerald-400 border-t-transparent" />
            <p className="mt-4 text-xs font-semibold text-zinc-200">
              Menyiapkan Tabloid ({progress.current}/{progress.total || "?"} halaman)...
            </p>
            <div className="mt-3 h-1.5 w-52 overflow-hidden rounded-full bg-zinc-800">
              <div
                className="h-full bg-emerald-400 transition-all duration-200"
                style={{ width: `${pct}%` }}
              />
            </div>
          </div>
        )}

        {error && (
          <div className="z-20 max-w-md rounded-xl border border-red-500/30 bg-red-950/40 p-6 text-center">
            <p className="text-sm font-semibold text-red-200">{error}</p>
            <a
              href={config.pdfUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="mt-4 inline-flex items-center rounded-lg bg-white px-4 py-2 text-xs font-semibold text-zinc-900"
            >
              Buka PDF Langsung
            </a>
          </div>
        )}

        <div
          className="transition-transform duration-200 origin-center"
          style={{ transform: `scale(${zoom})`, width: "100%", maxWidth: "1080px" }}
        >
          <div ref={bookRef} className="mx-auto" />
        </div>
      </div>

      {/* Hint Footer */}
      <div className="border-t border-white/10 bg-zinc-900/70 px-4 py-2 text-center text-[11px] text-zinc-400">
        Tarik sudut halaman, klik tepi halaman, atau gunakan tombol panah kiri/kanan pada keyboard untuk membalik halaman tabloid.
      </div>
    </div>
  )
}

const rootEl = document.getElementById("flayer-viewer-root")
if (rootEl && rootEl.dataset.config) {
  const cfg = JSON.parse(rootEl.dataset.config) as FlayerViewerConfig
  createRoot(rootEl).render(
    <React.StrictMode>
      <FlayerFlipbookApp config={cfg} />
    </React.StrictMode>
  )
}
