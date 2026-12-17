import QRCode from "qrcode"

function loadLogoImage(src: string): Promise<HTMLImageElement | null> {
  return new Promise((resolve) => {
    if (!src) {
      resolve(null)
      return
    }
    const img = new Image()
    img.crossOrigin = "anonymous"
    img.onload = () => resolve(img)
    img.onerror = () => resolve(null)
    img.src = src
  })
}

async function fetchAsDataUri(src: string): Promise<string | null> {
  if (!src) return null
  try {
    const res = await fetch(src)
    if (!res.ok) return null
    const blob = await res.blob()
    return await new Promise<string | null>((resolve) => {
      const reader = new FileReader()
      reader.onloadend = () => resolve(typeof reader.result === "string" ? reader.result : null)
      reader.onerror = () => resolve(null)
      reader.readAsDataURL(blob)
    })
  } catch {
    return null
  }
}

function getLogoBgFill(logoBg: string): string {
  switch (logoBg) {
    case "dark":
      return "#022C22"
    case "glass":
      return "#18181b"
    default:
      return "#ffffff"
  }
}

async function initComingSoonQr() {
  const container = document.getElementById("cs-qr-container")
  const canvas = document.getElementById("cs-qr-canvas") as HTMLCanvasElement | null
  const downloadPngBtn = document.getElementById("cs-qr-download-png")
  const downloadSvgBtn = document.getElementById("cs-qr-download-svg")
  const copyBtn = document.getElementById("cs-qr-copy-url")

  if (!container || !canvas) return

  const targetUrl = container.dataset.url || `${window.location.origin}/coming-soon`
  const logoUrl = container.dataset.logo || "/images/header.png"
  const logoBg = container.dataset.logoBg || "white"
  const badgeFill = getLogoBgFill(logoBg)

  await QRCode.toCanvas(canvas, targetUrl, {
    width: 640,
    margin: 2,
    errorCorrectionLevel: "H",
    color: {
      dark: "#09090b",
      light: "#ffffff",
    },
  })

  // Override inline pixel dimensions set by node-qrcode so CSS container sizing applies cleanly
  canvas.style.width = "100%"
  canvas.style.height = "100%"

  const logoImg = await loadLogoImage(logoUrl)
  if (logoImg) {
    const ctx = canvas.getContext("2d")
    if (ctx) {
      const size = canvas.width
      const center = size / 2
      const outerRadius = size * 0.135
      const innerRadius = size * 0.115

      // Crisp white halo separating QR modules from the center badge
      ctx.save()
      ctx.beginPath()
      ctx.arc(center, center, outerRadius, 0, Math.PI * 2)
      ctx.fillStyle = "#ffffff"
      ctx.fill()

      // Badge background matching logo setting
      ctx.beginPath()
      ctx.arc(center, center, innerRadius, 0, Math.PI * 2)
      ctx.fillStyle = badgeFill
      ctx.fill()
      ctx.clip()

      // Draw centered logo inside badge with comfortable padding
      const pad = innerRadius * 0.28
      const box = (innerRadius - pad) * 2
      const ratio = Math.min(box / Math.max(logoImg.naturalWidth, 1), box / Math.max(logoImg.naturalHeight, 1))
      const drawW = logoImg.naturalWidth * ratio
      const drawH = logoImg.naturalHeight * ratio
      ctx.drawImage(logoImg, center - drawW / 2, center - drawH / 2, drawW, drawH)
      ctx.restore()
    }
  }

  downloadPngBtn?.addEventListener("click", () => {
    const link = document.createElement("a")
    link.download = "qrcode-coming-soon-saans.png"
    link.href = canvas.toDataURL("image/png")
    link.click()
  })

  downloadSvgBtn?.addEventListener("click", async () => {
    try {
      let svgString = await QRCode.toString(targetUrl, {
        type: "svg",
        margin: 2,
        errorCorrectionLevel: "H",
        color: {
          dark: "#09090b",
          light: "#ffffff",
        },
      })

      const dataUri = await fetchAsDataUri(logoUrl)
      if (dataUri) {
        const viewBoxMatch = svgString.match(/viewBox="0 0 (\d+) (\d+)"/)
        const vbSize = viewBoxMatch ? Number(viewBoxMatch[1]) : 41
        const c = vbSize / 2
        const rOuter = (vbSize * 0.135).toFixed(2)
        const rInner = (vbSize * 0.115).toFixed(2)
        const imgSize = (vbSize * 0.165).toFixed(2)
        const imgPos = (c - Number(imgSize) / 2).toFixed(2)

        const overlay = [
          `<circle cx="${c}" cy="${c}" r="${rOuter}" fill="#ffffff"/>`,
          `<circle cx="${c}" cy="${c}" r="${rInner}" fill="${badgeFill}"/>`,
          `<image href="${dataUri}" x="${imgPos}" y="${imgPos}" width="${imgSize}" height="${imgSize}" preserveAspectRatio="xMidYMid meet"/>`,
        ].join("")

        svgString = svgString.replace("</svg>", `${overlay}</svg>`)
      }

      const blob = new Blob([svgString], { type: "image/svg+xml;charset=utf-8" })
      const url = URL.createObjectURL(blob)
      const link = document.createElement("a")
      link.download = "qrcode-coming-soon-saans.svg"
      link.href = url
      link.click()
      setTimeout(() => URL.revokeObjectURL(url), 1000)
    } catch (err) {
      console.error("[ComingSoonQR]", err)
    }
  })

  copyBtn?.addEventListener("click", async () => {
    try {
      await navigator.clipboard.writeText(targetUrl)
      const original = copyBtn.textContent
      copyBtn.textContent = "Tersalin!"
      setTimeout(() => {
        copyBtn.textContent = original || "Salin"
      }, 1500)
    } catch {
      // ignore clipboard errors
    }
  })
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initComingSoonQr)
} else {
  initComingSoonQr()
}
