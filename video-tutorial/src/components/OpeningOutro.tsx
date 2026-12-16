import React from "react";
import { AbsoluteFill, Img, interpolate, staticFile, useCurrentFrame, useVideoConfig } from "remotion";
import { EASE_OUT_EXPO, FONT_STACK_SANS, PALETTE } from "../theme";

export const OpeningScene: React.FC<{ durationS: number }> = ({ durationS }) => {
  const frame = useCurrentFrame();
  const { fps } = useVideoConfig();
  const t = frame / fps;

  const logoP = interpolate(t, [0.15, 0.95], [0, 1], {
    easing: EASE_OUT_EXPO,
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });
  const titleP = interpolate(t, [2.15, 3.15], [0, 1], {
    easing: EASE_OUT_EXPO,
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });
  const tagP = interpolate(t, [2.65, 3.55], [0, 1], {
    easing: EASE_OUT_EXPO,
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });
  const lineW = interpolate(t, [2.35, 3.4], [0, 180], {
    easing: EASE_OUT_EXPO,
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });
  const exitOpacity = interpolate(t, [durationS - 0.55, durationS], [1, 0], {
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });

  return (
    <AbsoluteFill
      style={{
        alignItems: "center",
        justifyContent: "center",
        paddingBottom: 60,
        opacity: exitOpacity,
        fontFamily: FONT_STACK_SANS,
      }}
    >
      {/* Warm cream editorial framing card */}
      <div
        style={{
          display: "flex",
          flexDirection: "column",
          alignItems: "center",
          textAlign: "center",
        }}
      >
        {/* Official Brand Logo Reveal */}
        <div
          style={{
            opacity: logoP,
            transform: `translateY(${interpolate(logoP, [0, 1], [28, 0])}px) scale(${interpolate(logoP, [0, 1], [0.92, 1])})`,
            padding: "28px 46px",
            borderRadius: 28,
            backgroundColor: "rgba(255, 252, 247, 0.85)",
            border: `1px solid ${PALETTE.surfaceBorder}`,
            boxShadow: "0 24px 60px rgba(45, 27, 17, 0.08)",
            marginBottom: 40,
          }}
        >
          <Img
            src={staticFile("images/nucomu_logo_brand.png")}
            style={{
              height: 78,
              width: "auto",
              display: "block",
            }}
          />
        </div>

        {/* Hairline coffee rule */}
        <div
          style={{
            width: lineW,
            height: 2,
            backgroundColor: PALETTE.caramelAccent,
            borderRadius: 2,
            marginBottom: 28,
            opacity: tagP,
          }}
        />

        {/* Main Title */}
        <h1
          style={{
            margin: 0,
            fontSize: 60,
            fontWeight: 700,
            color: PALETTE.espressoDark,
            letterSpacing: "-0.025em",
            lineHeight: 1.15,
            opacity: titleP,
            transform: `translateY(${interpolate(titleP, [0, 1], [22, 0])}px)`,
          }}
        >
          Panduan Website Nucomu Caffe
        </h1>

        {/* Warm subtitle */}
        <p
          style={{
            margin: "16px 0 0",
            fontSize: 23,
            fontWeight: 400,
            color: PALETTE.roastMid,
            letterSpacing: "0.01em",
            opacity: tagP,
            transform: `translateY(${interpolate(tagP, [0, 1], [14, 0])}px)`,
          }}
        >
          Cara pesan kopi, lihat ulasan, hingga reservasi acara dengan mudah
        </p>
      </div>
    </AbsoluteFill>
  );
};

export const OutroScene: React.FC<{ durationS: number }> = ({ durationS }) => {
  const frame = useCurrentFrame();
  const { fps } = useVideoConfig();
  const t = frame / fps;

  const enterP = interpolate(t, [0, 0.75], [0, 1], {
    easing: EASE_OUT_EXPO,
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });
  const ctaP = interpolate(t, [0.45, 1.25], [0, 1], {
    easing: EASE_OUT_EXPO,
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });

  // Gentle settle hold through final frame
  const holdScale = interpolate(t, [0, durationS], [0.985, 1.0]);

  return (
    <AbsoluteFill
      style={{
        alignItems: "center",
        justifyContent: "center",
        paddingBottom: 68,
        fontFamily: FONT_STACK_SANS,
      }}
    >
      <div
        style={{
          display: "flex",
          flexDirection: "column",
          alignItems: "center",
          textAlign: "center",
          opacity: enterP,
          transform: `scale(${holdScale}) translateY(${interpolate(enterP, [0, 1], [24, 0])}px)`,
        }}
      >
        <div
          style={{
            padding: "24px 44px",
            borderRadius: 26,
            backgroundColor: PALETTE.surfaceCard,
            border: `1px solid ${PALETTE.surfaceBorder}`,
            boxShadow: "0 24px 56px rgba(45, 27, 17, 0.10)",
            marginBottom: 32,
          }}
        >
          <Img
            src={staticFile("images/nucomu_logo_brand.png")}
            style={{
              height: 68,
              width: "auto",
              display: "block",
            }}
          />
        </div>

        <div
          style={{
            fontSize: 44,
            fontWeight: 700,
            color: PALETTE.espressoDark,
            letterSpacing: "-0.02em",
            marginBottom: 12,
          }}
        >
          Nucomu Caffe
        </div>

        <div
          style={{
            fontSize: 21,
            fontWeight: 400,
            color: PALETTE.roastMid,
            marginBottom: 28,
            opacity: ctaP,
          }}
        >
          Jl. Mayor Sujadi, Plosokandang, Kedungwaru, Tulungagung · @nucomu.cafe
        </div>

        <div
          style={{
            opacity: ctaP,
            transform: `translateY(${interpolate(ctaP, [0, 1], [14, 0])}px)`,
            backgroundColor: PALETTE.espressoDark,
            color: PALETTE.offWhite,
            padding: "16px 36px",
            borderRadius: 999,
            fontSize: 21,
            fontWeight: 600,
            letterSpacing: "0.01em",
            boxShadow: "0 14px 32px rgba(36, 22, 16, 0.18)",
          }}
        >
          Kunjungi Website Kami Sekarang
        </div>
      </div>
    </AbsoluteFill>
  );
};
