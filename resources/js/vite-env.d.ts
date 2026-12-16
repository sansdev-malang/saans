/// <reference types="vite/client" />

declare module "page-flip" {
  export class PageFlip {
    constructor(htmlElement: HTMLElement, settings: Record<string, unknown>)
    loadFromHTML(items: NodeListOf<Element> | HTMLElement[]): void
    flipNext(corner?: "top" | "bottom"): void
    flipPrev(corner?: "top" | "bottom"): void
    on(eventName: string, callback: (e: { data?: unknown }) => void): void
    destroy(): void
  }
}
