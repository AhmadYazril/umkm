import React from "react";
import { interpolate } from "remotion";
import { EASE_OUT_EXPO, FONT_STACK_SANS, LAYOUT, PALETTE } from "../theme";

export interface KeyStepItem {
  label: string;
  detail?: string;
  showAtAbsS: number;
}

export interface KeyTextRailProps {
  badge: string;
  heading: string;
  subtitle: string;
  items: KeyStepItem[];
  absTimeS: number;
  sceneStartAbsS: number;
}

export const KeyTextRail: React.FC<KeyTextRailProps> = ({
  badge,
  heading,
  subtitle,
  items,
  absTimeS,
  sceneStartAbsS,
}) => {
  const headerP = interpolate(absTimeS - sceneStartAbsS, [0, 0.45], [0, 1], {
    easing: EASE_OUT_EXPO,
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });

  // Determine currently highlighted step (latest visible item)
  let activeIdx = -1;
  items.forEach((it, idx) => {
    if (absTimeS >= it.showAtAbsS) {
      activeIdx = idx;
    }
  });

  return (
    <div
      style={{
        position: "absolute",
        left: LAYOUT.railX,
        top: LAYOUT.railY,
        width: LAYOUT.railWidth,
        fontFamily: FONT_STACK_SANS,
        pointerEvents: "none",
      }}
    >
      {/* Scene badge + header */}
      <div
        style={{
          opacity: headerP,
          transform: `translateY(${interpolate(headerP, [0, 1], [16, 0])}px)`,
          marginBottom: 28,
        }}
      >
        <div
          style={{
            display: "inline-flex",
            alignItems: "center",
            gap: 8,
            padding: "6px 14px",
            borderRadius: 999,
            backgroundColor: "#EADCCB",
            color: PALETTE.espresso,
            fontSize: 12,
            fontWeight: 700,
            letterSpacing: "0.1em",
            textTransform: "uppercase",
            marginBottom: 14,
          }}
        >
          <span
            style={{
              width: 7,
              height: 7,
              borderRadius: "50%",
              backgroundColor: PALETTE.caramelAccent,
              display: "inline-block",
            }}
          />
          {badge}
        </div>

        <div
          style={{
            fontSize: 34,
            fontWeight: 700,
            lineHeight: 1.15,
            color: PALETTE.espressoDark,
            letterSpacing: "-0.02em",
            marginBottom: 10,
          }}
        >
          {heading}
        </div>

        <div
          style={{
            fontSize: 16,
            fontWeight: 400,
            lineHeight: 1.48,
            color: PALETTE.roastMid,
          }}
        >
          {subtitle}
        </div>
      </div>

      {/* Sequential Key-Text Cards */}
      <div style={{ display: "flex", flexDirection: "column", gap: 14 }}>
        {items.map((item, idx) => {
          const revealP = interpolate(absTimeS - item.showAtAbsS, [0, 0.42], [0, 1], {
            easing: EASE_OUT_EXPO,
            extrapolateLeft: "clamp",
            extrapolateRight: "clamp",
          });
          if (revealP <= 0.01) {
            return null;
          }
          const isActive = idx === activeIdx;
          const isDone = idx < activeIdx;
          const slideX = interpolate(revealP, [0, 1], [-22, 0]);

          return (
            <div
              key={item.label}
              style={{
                opacity: revealP,
                transform: `translateX(${slideX}px)`,
                backgroundColor: isActive ? PALETTE.espressoDark : PALETTE.surfaceCard,
                border: `1px solid ${isActive ? PALETTE.espressoDark : PALETTE.surfaceBorder}`,
                borderRadius: 16,
                padding: "16px 20px",
                boxShadow: isActive
                  ? "0 16px 34px rgba(36, 22, 16, 0.16)"
                  : "0 4px 12px rgba(45, 27, 17, 0.04)",
                display: "flex",
                alignItems: "center",
                gap: 14,
              }}
            >
              <div
                style={{
                  width: 30,
                  height: 30,
                  borderRadius: "50%",
                  backgroundColor: isActive
                    ? PALETTE.caramelAccent
                    : isDone
                    ? "#D9E8DE"
                    : "#EDE2D3",
                  color: isActive
                    ? "#FFFFFF"
                    : isDone
                    ? PALETTE.brandGreen
                    : PALETTE.espresso,
                  fontSize: 13,
                  fontWeight: 700,
                  display: "flex",
                  alignItems: "center",
                  justifyContent: "center",
                  flexShrink: 0,
                }}
              >
                {isDone ? "✓" : `0${idx + 1}`}
              </div>

              <div>
                <div
                  style={{
                    fontSize: 19,
                    fontWeight: 700,
                    color: isActive ? PALETTE.offWhite : PALETTE.espressoDark,
                    lineHeight: 1.25,
                  }}
                >
                  {item.label}
                </div>
                {item.detail ? (
                  <div
                    style={{
                      fontSize: 13.5,
                      fontWeight: 400,
                      color: isActive ? "#DFCDBD" : PALETTE.roastMid,
                      marginTop: 3,
                    }}
                  >
                    {item.detail}
                  </div>
                ) : null}
              </div>
            </div>
          );
        })}
      </div>
    </div>
  );
};
