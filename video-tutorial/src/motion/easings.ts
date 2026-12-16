import { Easing } from "remotion";

export const NATIVE_FPS = 60;
export const VIDEO_WIDTH = 1920;
export const VIDEO_HEIGHT = 1080;

export const EASE_WHIP = Easing.bezier(0.88, 0, 0.12, 1);
export const EASE_SPEED_RAMP = Easing.bezier(0.82, 0, 0.16, 1);
export const EASE_SILKY_OUT = Easing.bezier(0.16, 1, 0.3, 1);
export const EASE_FOCUS_PULL = Easing.bezier(0.32, 0, 0.2, 1);
