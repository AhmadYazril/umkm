import { Easing } from "remotion";

export const VIDEO_FPS = 30;
export const VIDEO_WIDTH = 1920;
export const VIDEO_HEIGHT = 1080;

export const PALETTE = {
  creamTop: "#FBF7F0",
  creamMid: "#F5ECE0",
  creamBottom: "#EAE0CE",
  surfaceCard: "#FFFCF8",
  surfaceBorder: "#E5D7C3",
  espressoDark: "#241610",
  espresso: "#3B261C",
  roastMid: "#6D5142",
  taupeMuted: "#9A8070",
  caramelAccent: "#B67D49",
  amberSoft: "#F5D9AD",
  brandGreen: "#1F6B4A",
  brandGold: "#E0A030",
  offWhite: "#FAF6EF",
} as const;

export const LAYOUT = {
  railX: 68,
  railY: 110,
  railWidth: 368,
  browserX: 468,
  browserY: 56,
  browserWidth: 1384,
  browserBarHeight: 38,
  browserViewportHeight: 778.5, // Exact 16:9 of 1920x1080 -> scale = 1384 / 1920 = 0.7208333
  subtitleBottom: 56,
} as const;

export const EASE_OUT_EXPO = Easing.bezier(0.16, 1, 0.3, 1);
export const EASE_IN_OUT_SMOOTH = Easing.bezier(0.42, 0, 0.2, 1);
export const EASE_POINTER = Easing.bezier(0.25, 1, 0.35, 1);

export const FONT_STACK_SANS =
  '"DM Sans", "Plus Jakarta Sans", "Segoe UI", -apple-system, BlinkMacSystemFont, sans-serif';
export const FONT_STACK_SERIF =
  '"Cormorant Garamond", "Georgia", serif';
