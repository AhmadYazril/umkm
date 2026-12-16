import React from "react";
import { interpolate } from "remotion";
import { EASE_POINTER, PALETTE } from "../theme";

export interface InteractionPos {
  x: number;
  y: number;
  w?: number;
  h?: number;
  rx?: number;
  ry?: number;
}

export interface InteractionEvent {
  t: number;
  kind: string;
  label: string;
  pos: InteractionPos | null;
}

export interface CursorOverlayProps {
  events: InteractionEvent[];
  clipTimeS: number;
  zoom?: number;
}

export const CursorOverlay: React.FC<CursorOverlayProps> = ({
  events,
  clipTimeS,
  zoom = 1,
}) => {
  const valid = events.filter((e): e is InteractionEvent & { pos: InteractionPos } => e.pos !== null);
  if (valid.length === 0) {
    return null;
  }

  let curX = valid[0].pos.x;
  let curY = valid[0].pos.y;

  // Glide smoothly into each waypoint over 0.45s ending at event.t
  for (let i = 1; i < valid.length; i++) {
    const prev = valid[i - 1];
    const curr = valid[i];
    const travelStart = Math.max(prev.t, curr.t - 0.46);
    if (clipTimeS >= curr.t) {
      curX = curr.pos.x;
      curY = curr.pos.y;
    } else if (clipTimeS > travelStart) {
      const p = interpolate(clipTimeS, [travelStart, curr.t], [0, 1], {
        easing: EASE_POINTER,
        extrapolateLeft: "clamp",
        extrapolateRight: "clamp",
      });
      curX = prev.pos.x + (curr.pos.x - prev.pos.x) * p;
      curY = prev.pos.y + (curr.pos.y - prev.pos.y) * p;
      break;
    } else {
      curX = prev.pos.x;
      curY = prev.pos.y;
      break;
    }
  }

  // Click feedback & expanding ripple rings
  const clicks = valid.filter((e) => e.kind === "click" && clipTimeS >= e.t && clipTimeS <= e.t + 0.55);
  const recentClick = clicks[clicks.length - 1];
  const cursorPressScale = recentClick
    ? interpolate(clipTimeS - recentClick.t, [0, 0.08, 0.22], [1, 0.84, 1], {
        extrapolateLeft: "clamp",
        extrapolateRight: "clamp",
      })
    : 1;

  // Keep cursor crisp without getting oversized under heavy zoom
  const invScale = 1 / Math.pow(Math.max(1, zoom), 0.45);

  return (
    <div style={{ position: "absolute", inset: 0, pointerEvents: "none" }}>
      {/* Soft click ripples */}
      {clicks.map((ck) => {
        const dt = clipTimeS - ck.t;
        const rSize = interpolate(dt, [0, 0.52], [14, 72], {
          easing: EASE_POINTER,
          extrapolateLeft: "clamp",
          extrapolateRight: "clamp",
        });
        const rOpacity = interpolate(dt, [0, 0.1, 0.52], [0.85, 0.72, 0], {
          extrapolateLeft: "clamp",
          extrapolateRight: "clamp",
        });
        return (
          <div
            key={`${ck.label}-${ck.t}`}
            style={{
              position: "absolute",
              left: ck.pos.x,
              top: ck.pos.y,
              width: rSize,
              height: rSize,
              borderRadius: "50%",
              border: `3.5px solid ${PALETTE.caramelAccent}`,
              backgroundColor: "rgba(182, 125, 73, 0.18)",
              opacity: rOpacity,
              transform: `translate(-50%, -50%) scale(${invScale})`,
            }}
          />
        );
      })}

      {/* High-contrast espresso & white pointer arrow */}
      <div
        style={{
          position: "absolute",
          left: curX,
          top: curY,
          transform: `translate(-4px, -3px) scale(${invScale * cursorPressScale})`,
          transformOrigin: "4px 3px",
          filter: "drop-shadow(0px 4px 10px rgba(24, 14, 8, 0.36))",
        }}
      >
        <svg width="36" height="36" viewBox="0 0 28 28" fill="none">
          <path
            d="M5.5 3.5L23.5 13.8L14.8 16.3L10.8 24.3L5.5 3.5Z"
            fill={PALETTE.espressoDark}
            stroke="#FFFFFF"
            strokeWidth="2.4"
            strokeLinejoin="round"
          />
        </svg>
      </div>
    </div>
  );
};
