import React from "react";
import { AbsoluteFill, interpolate, useCurrentFrame } from "remotion";
import { PALETTE } from "../theme";

export const WarmBackdrop: React.FC = () => {
  const frame = useCurrentFrame();
  // Slow breathing ambient warmth drift across 76s (invisible subtly alive backdrop)
  const driftX = interpolate(frame, [0, 2274], [18, 28]);
  const driftY = interpolate(frame, [0, 2274], [22, 34]);

  return (
    <AbsoluteFill style={{ backgroundColor: PALETTE.creamMid, overflow: "hidden" }}>
      {/* Soft cream -> warm latte gradient */}
      <AbsoluteFill
        style={{
          background: `linear-gradient(142deg, ${PALETTE.creamTop} 0%, ${PALETTE.creamMid} 52%, ${PALETTE.creamBottom} 100%)`,
        }}
      />

      {/* Subtle warm radial glow behind workspace */}
      <div
        style={{
          position: "absolute",
          left: `${driftX}%`,
          top: `${driftY}%`,
          width: 1180,
          height: 1180,
          borderRadius: "50%",
          background:
            "radial-gradient(circle, rgba(255,252,246,0.82) 0%, rgba(242,226,204,0.28) 55%, rgba(242,226,204,0) 76%)",
          transform: "translate(-35%, -35%)",
          pointerEvents: "none",
        }}
      />

      {/* Delicate minimal coffee-ring geometric lines in corner */}
      <svg
        width="1920"
        height="1080"
        viewBox="0 0 1920 1080"
        style={{ position: "absolute", inset: 0, opacity: 0.24, pointerEvents: "none" }}
      >
        <circle
          cx="1810"
          cy="115"
          r="210"
          fill="none"
          stroke={PALETTE.caramelAccent}
          strokeWidth="1.2"
          strokeOpacity="0.22"
        />
        <circle
          cx="1810"
          cy="115"
          r="256"
          fill="none"
          stroke={PALETTE.caramelAccent}
          strokeWidth="0.9"
          strokeOpacity="0.14"
        />
        <circle
          cx="130"
          cy="975"
          r="190"
          fill="none"
          stroke={PALETTE.roastMid}
          strokeWidth="1"
          strokeOpacity="0.14"
        />
      </svg>

      {/* Ultra-fine tactile paper grain texture */}
      <svg
        width="1920"
        height="1080"
        style={{ position: "absolute", inset: 0, opacity: 0.032, pointerEvents: "none" }}
      >
        <filter id="warmPaperGrain">
          <feTurbulence type="fractalNoise" baseFrequency="0.82" numOctaves="3" stitchTiles="stitch" />
          <feColorMatrix type="saturate" values="0" />
        </filter>
        <rect width="1920" height="1080" filter="url(#warmPaperGrain)" />
      </svg>
    </AbsoluteFill>
  );
};
