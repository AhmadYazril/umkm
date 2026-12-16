import React from "react";
import { interpolate, useCurrentFrame, useVideoConfig } from "remotion";
import { FONT_STACK_SANS, LAYOUT, PALETTE } from "../theme";

export interface SubtitleCue {
  id: string;
  scene: number;
  start_s: number;
  end_s: number;
  subtitle: string;
}

export const SubtitleBar: React.FC<{ cues: SubtitleCue[] }> = ({ cues }) => {
  const frame = useCurrentFrame();
  const { fps } = useVideoConfig();
  const t = frame / fps;

  const active = cues.find((c) => t >= c.start_s - 0.04 && t <= c.end_s + 0.14);
  if (!active) {
    return null;
  }

  const fadeIn = interpolate(t, [active.start_s - 0.04, active.start_s + 0.12], [0, 1], {
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });
  const fadeOut = interpolate(t, [active.end_s - 0.04, active.end_s + 0.14], [1, 0], {
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });
  const opacity = Math.min(fadeIn, fadeOut);
  const slideY = interpolate(fadeIn, [0, 1], [8, 0]);

  return (
    <div
      style={{
        position: "absolute",
        left: 140,
        right: 140,
        bottom: LAYOUT.subtitleBottom,
        display: "flex",
        justifyContent: "center",
        pointerEvents: "none",
        opacity,
        transform: `translateY(${slideY}px)`,
      }}
    >
      <div
        style={{
          backgroundColor: "rgba(33, 21, 15, 0.90)",
          color: PALETTE.offWhite,
          fontFamily: FONT_STACK_SANS,
          fontSize: 28,
          fontWeight: 500,
          lineHeight: 1.38,
          letterSpacing: "0.005em",
          padding: "13px 28px",
          borderRadius: 14,
          border: "1px solid rgba(245, 226, 200, 0.16)",
          boxShadow: "0 12px 32px rgba(24, 14, 10, 0.24)",
          textAlign: "center",
          maxWidth: 1320,
        }}
      >
        {active.subtitle}
      </div>
    </div>
  );
};
