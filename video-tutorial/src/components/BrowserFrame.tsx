import React from "react";
import { EASE_OUT_EXPO, FONT_STACK_SANS, LAYOUT, PALETTE } from "../theme";
import { interpolate } from "remotion";

export interface BrowserFrameProps {
  title?: string;
  addressLabel?: string;
  enterProgress?: number; // 0..1
  fx?: number; // camera focus X in 0..1
  fy?: number; // camera focus Y in 0..1
  zoom?: number; // >= 1.0
  children: React.ReactNode;
}

export const BrowserFrame: React.FC<BrowserFrameProps> = ({
  title = "Nucomu Caffe",
  addressLabel = "Nucomu Caffe — Website Resmi",
  enterProgress = 1,
  fx = 0.5,
  fy = 0.5,
  zoom = 1,
  children,
}) => {
  const slideY = interpolate(enterProgress, [0, 1], [28, 0], {
    easing: EASE_OUT_EXPO,
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });
  const frameScale = interpolate(enterProgress, [0, 1], [0.972, 1], {
    easing: EASE_OUT_EXPO,
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });
  const opacity = interpolate(enterProgress, [0, 0.4], [0, 1], {
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });

  // Camera zoom math locked to exact viewport bounds (never escapes container edges!)
  const vpW = LAYOUT.browserWidth;
  const vpH = LAYOUT.browserViewportHeight;
  const clampedZoom = Math.max(1, zoom);
  const rawTx = vpW * 0.5 - fx * vpW * clampedZoom;
  const rawTy = vpH * 0.5 - fy * vpH * clampedZoom;
  const minTx = vpW * (1 - clampedZoom);
  const minTy = vpH * (1 - clampedZoom);
  const tx = Math.max(minTx, Math.min(0, rawTx));
  const ty = Math.max(minTy, Math.min(0, rawTy));

  const scaleToBrowser = vpW / 1920;

  return (
    <div
      style={{
        position: "absolute",
        left: LAYOUT.browserX,
        top: LAYOUT.browserY,
        width: vpW,
        height: LAYOUT.browserBarHeight + vpH,
        borderRadius: 20,
        backgroundColor: PALETTE.surfaceCard,
        border: `1px solid ${PALETTE.surfaceBorder}`,
        boxShadow:
          "0 34px 74px -18px rgba(42, 24, 15, 0.20), 0 12px 28px -8px rgba(42, 24, 15, 0.08)",
        overflow: "hidden",
        opacity,
        transform: `translateY(${slideY}px) scale(${frameScale})`,
        transformOrigin: "center center",
      }}
    >
      {/* Warm minimalist desktop browser bar */}
      <div
        style={{
          height: LAYOUT.browserBarHeight,
          backgroundColor: "#F6EFE4",
          borderBottom: `1px solid ${PALETTE.surfaceBorder}`,
          display: "flex",
          alignItems: "center",
          justifyContent: "space-between",
          padding: "0 16px",
          fontFamily: FONT_STACK_SANS,
        }}
      >
        <div style={{ display: "flex", alignItems: "center", gap: 7 }}>
          <span
            style={{
              width: 10,
              height: 10,
              borderRadius: "50%",
              backgroundColor: "#D8A48F",
              display: "inline-block",
            }}
          />
          <span
            style={{
              width: 10,
              height: 10,
              borderRadius: "50%",
              backgroundColor: "#DFC39D",
              display: "inline-block",
            }}
          />
          <span
            style={{
              width: 10,
              height: 10,
              borderRadius: "50%",
              backgroundColor: "#B7C7AF",
              display: "inline-block",
            }}
          />
        </div>

        <div
          style={{
            height: 24,
            minWidth: 340,
            padding: "0 18px",
            borderRadius: 999,
            backgroundColor: PALETTE.surfaceCard,
            border: "1px solid #E8DCCB",
            display: "flex",
            alignItems: "center",
            justifyContent: "center",
            gap: 8,
            fontSize: 12,
            fontWeight: 600,
            color: PALETTE.roastMid,
            letterSpacing: "0.01em",
          }}
        >
          <span
            style={{
              width: 7,
              height: 7,
              borderRadius: "50%",
              backgroundColor: PALETTE.brandGreen,
              display: "inline-block",
            }}
          />
          <span>{addressLabel}</span>
        </div>

        <div
          style={{
            fontSize: 11,
            fontWeight: 600,
            color: PALETTE.taupeMuted,
            letterSpacing: "0.04em",
            textTransform: "uppercase",
          }}
        >
          {title}
        </div>
      </div>

      {/* Browser 16:9 viewport with bounded camera transform */}
      <div
        style={{
          position: "relative",
          width: vpW,
          height: vpH,
          overflow: "hidden",
          backgroundColor: "#FFFFFF",
        }}
      >
        {/* Inner 1920x1080 virtual stage scaled cleanly into browser viewport */}
        <div
          style={{
            position: "absolute",
            left: 0,
            top: 0,
            width: 1920,
            height: 1080,
            transformOrigin: "0 0",
            transform: `translate(${tx}px, ${ty}px) scale(${scaleToBrowser * clampedZoom})`,
          }}
        >
          {children}
        </div>
      </div>
    </div>
  );
};
