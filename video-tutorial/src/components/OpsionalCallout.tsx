import React from "react";
import { interpolate } from "remotion";
import { EASE_OUT_EXPO, FONT_STACK_SANS, PALETTE } from "../theme";

export interface OpsionalCalloutProps {
  notesBox: { x: number; y: number; w?: number; h?: number; rx?: number; ry?: number } | null;
  absTimeS: number;
  startAbsS: number;
  endAbsS: number;
}

export const OpsionalCallout: React.FC<OpsionalCalloutProps> = ({
  notesBox,
  absTimeS,
  startAbsS,
  endAbsS,
}) => {
  if (!notesBox || absTimeS < startAbsS || absTimeS > endAbsS) {
    return null;
  }

  const enterP = interpolate(absTimeS, [startAbsS, startAbsS + 0.38], [0, 1], {
    easing: EASE_OUT_EXPO,
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });
  const exitP = interpolate(absTimeS, [endAbsS - 0.32, endAbsS], [1, 0], {
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });
  const opacity = Math.min(enterP, exitP);

  // Box coordinates inside 1920x1080 real page
  const rx = notesBox.rx ?? notesBox.x - 151;
  const ry = notesBox.ry ?? notesBox.y - 15;
  const w = notesBox.w ?? 303;
  const h = notesBox.h ?? 31;

  // Position callout card neatly to the LEFT of the right-hand checkout drawer
  // so it never clips off the 1920px right edge and points straight to the notes input!
  const cardRightX = rx - 22;
  const cardCenterY = ry + h * 0.5;
  const shiftX = interpolate(enterP, [0, 1], [-16, 0]);

  return (
    <div style={{ position: "absolute", inset: 0, pointerEvents: "none", opacity }}>
      {/* Warm highlight ring around real Catatan Tambahan input */}
      <div
        style={{
          position: "absolute",
          left: rx - 4,
          top: ry - 4,
          width: w + 8,
          height: h + 8,
          borderRadius: 10,
          border: `2.5px solid ${PALETTE.caramelAccent}`,
          backgroundColor: "rgba(182, 125, 73, 0.08)",
          boxShadow: "0 0 0 4px rgba(245, 217, 173, 0.35)",
        }}
      />

      {/* Callout badge + pointer arrow aligned to left edge of notes field */}
      <div
        style={{
          position: "absolute",
          left: cardRightX,
          top: cardCenterY,
          transform: `translate(-100%, -50%) translateX(${shiftX}px)`,
          display: "flex",
          alignItems: "center",
          fontFamily: FONT_STACK_SANS,
        }}
      >
        <div
          style={{
            backgroundColor: PALETTE.espressoDark,
            color: PALETTE.offWhite,
            padding: "8px 16px",
            borderRadius: 12,
            border: `1.5px solid ${PALETTE.caramelAccent}`,
            boxShadow: "0 12px 26px rgba(32, 18, 12, 0.28)",
            display: "flex",
            alignItems: "center",
            gap: 8,
            whiteSpace: "nowrap",
          }}
        >
          <span
            style={{
              width: 8,
              height: 8,
              borderRadius: "50%",
              backgroundColor: PALETTE.amberSoft,
              display: "inline-block",
            }}
          />
          <span style={{ fontSize: 15, fontWeight: 700, letterSpacing: "0.02em" }}>
            Opsional
          </span>
          <span style={{ fontSize: 13, fontWeight: 400, color: "#E2D0BF" }}>
            · Boleh dikosongkan
          </span>
        </div>

        {/* Crisp triangular connector */}
        <svg width="16" height="14" viewBox="0 0 16 14" style={{ marginLeft: -1 }}>
          <path d="M0 7H13M13 7L8 2M13 7L8 12" stroke={PALETTE.caramelAccent} strokeWidth="2.2" fill="none" strokeLinecap="round" strokeLinejoin="round" />
        </svg>
      </div>
    </div>
  );
};
