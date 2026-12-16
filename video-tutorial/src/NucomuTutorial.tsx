import React from "react";
import { AbsoluteFill, interpolate, Sequence, staticFile, useCurrentFrame, useVideoConfig } from "remotion";
import { Audio, Video } from "@remotion/media";
import timelineRaw from "./timeline_manifest.json";
import interactionsRaw from "./interactions_meta.json";
import { EASE_IN_OUT_SMOOTH, FONT_STACK_SANS } from "./theme";
import { WarmBackdrop } from "./components/WarmBackdrop";
import { BrowserFrame } from "./components/BrowserFrame";
import { CursorOverlay, InteractionEvent } from "./components/CursorOverlay";
import { KeyStepItem, KeyTextRail } from "./components/KeyTextRail";
import { OpsionalCallout } from "./components/OpsionalCallout";
import { OpeningScene, OutroScene } from "./components/OpeningOutro";
import { SubtitleBar, SubtitleCue } from "./components/SubtitleBar";

interface SceneMeta {
  clip: string;
  duration: number;
  events: InteractionEvent[];
}

const INTERACTIONS = interactionsRaw as Record<"scene2" | "scene3" | "scene4" | "scene5", SceneMeta>;
const CUES = timelineRaw.cues as SubtitleCue[];

// Precompute smooth multi-point camera keyframes inside viewport
function evalCamera(
  tRel: number,
  keyframes: Array<{ t: number; zoom: number; fx: number; fy: number }>
): { zoom: number; fx: number; fy: number } {
  if (tRel <= keyframes[0].t) {
    return keyframes[0];
  }
  for (let i = 1; i < keyframes.length; i++) {
    const a = keyframes[i - 1];
    const b = keyframes[i];
    if (tRel <= b.t) {
      const p = interpolate(tRel, [a.t, b.t], [0, 1], {
        easing: EASE_IN_OUT_SMOOTH,
        extrapolateLeft: "clamp",
        extrapolateRight: "clamp",
      });
      return {
        zoom: a.zoom + (b.zoom - a.zoom) * p,
        fx: a.fx + (b.fx - a.fx) * p,
        fy: a.fy + (b.fy - a.fy) * p,
      };
    }
  }
  return keyframes[keyframes.length - 1];
}

interface ScreenSceneProps {
  startAbsS: number;
  endAbsS: number;
  clipPath: string;
  trimBeforeS?: number;
  playbackRate?: number;
  addressLabel: string;
  barTag: string;
  railBadge: string;
  railHeading: string;
  railSubtitle: string;
  railItems: KeyStepItem[];
  events: InteractionEvent[];
  cameraKeyframes: Array<{ t: number; zoom: number; fx: number; fy: number }>;
  children?: (ctx: { absT: number; relT: number; clipT: number; zoom: number }) => React.ReactNode;
}

const ScreenScene: React.FC<ScreenSceneProps> = ({
  startAbsS,
  endAbsS,
  clipPath,
  trimBeforeS = 0,
  playbackRate = 1,
  addressLabel,
  barTag,
  railBadge,
  railHeading,
  railSubtitle,
  railItems,
  events,
  cameraKeyframes,
  children,
}) => {
  const frame = useCurrentFrame();
  const { fps } = useVideoConfig();
  const relT = frame / fps;
  const absT = startAbsS + relT;
  const durS = endAbsS - startAbsS;

  // Gentle fade/slide transition at scene edges (never abrupt cuts)
  const enterP = interpolate(relT, [0, 0.5], [0, 1], {
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });
  const exitOpacity = interpolate(relT, [durS - 0.35, durS], [1, 0], {
    extrapolateLeft: "clamp",
    extrapolateRight: "clamp",
  });

  const cam = evalCamera(relT, cameraKeyframes);
  const clipT = trimBeforeS + relT * playbackRate;
  const trimBeforeFrames = Math.round(trimBeforeS * fps);

  return (
    <AbsoluteFill style={{ opacity: Math.min(enterP > 0 ? 1 : 0, exitOpacity) }}>
      <KeyTextRail
        badge={railBadge}
        heading={railHeading}
        subtitle={railSubtitle}
        items={railItems}
        absTimeS={absT}
        sceneStartAbsS={startAbsS}
      />

      <BrowserFrame
        title={barTag}
        addressLabel={addressLabel}
        enterProgress={enterP}
        fx={cam.fx}
        fy={cam.fy}
        zoom={cam.zoom}
      >
        <Video
          src={staticFile(clipPath)}
          trimBefore={trimBeforeFrames}
          playbackRate={playbackRate}
          muted
          style={{ width: 1920, height: 1080, display: "block" }}
        />

        {children ? children({ absT, relT, clipT, zoom: cam.zoom }) : null}
        <CursorOverlay events={events} clipTimeS={clipT} zoom={cam.zoom} />
      </BrowserFrame>
    </AbsoluteFill>
  );
};

export const NucomuTutorial: React.FC = () => {
  const { fps } = useVideoConfig();

  const notesEvent = INTERACTIONS.scene3.events.find((e) => e.label === "focus_notes");
  const notesPos = notesEvent?.pos ?? null;

  const s = (sec: number) => Math.round(sec * fps);

  return (
    <AbsoluteFill style={{ fontFamily: FONT_STACK_SANS }}>
      {/* Local DM Sans variable font matching website typography */}
      <style>{`
        @font-face {
          font-family: 'DM Sans';
          src: url('${staticFile("fonts/dm-sans-latin.woff2")}') format('woff2');
          font-weight: 100 900;
          font-style: normal;
          font-display: swap;
        }
      `}</style>

      <WarmBackdrop />

      {/* Master Mixed Audio: Warm Indonesian Female Barista VO + 18% Duck-Mixed Lo-Fi Cafe BGM */}
      <Audio src={staticFile("audio/audio_master.wav")} />

      {/* ADEGAN 1: OPENING (0.00s - 7.10s) */}
      <Sequence durationInFrames={s(7.15)}>
        <OpeningScene durationS={7.15} />
      </Sequence>

      {/* ADEGAN 2: COMPANY PROFILE (7.10s - 18.40s) */}
      <Sequence from={s(7.1)} durationInFrames={s(11.35)}>
        <ScreenScene
          startAbsS={7.1}
          endAbsS={18.4}
          clipPath={INTERACTIONS.scene2.clip}
          trimBeforeS={0}
          playbackRate={1.0}
          addressLabel="Nucomu Caffe — Beranda & Profil"
          barTag="Desktop · 1920×1080"
          railBadge="02 · PROFIL KAFE"
          railHeading="Kenali Nucomu"
          railSubtitle="Cerita singkat, menu unggulan, hingga lokasi kafe dalam satu beranda."
          railItems={[
            { label: "Kenali Kami", detail: "Kisah & suasana nyaman Nucomu", showAtAbsS: 7.75 },
            { label: "Menu Andalan", detail: "Kopi signature, dessert & makanan", showAtAbsS: 11.35 },
            { label: "Lokasi & Jam Buka", detail: "Peta Google Maps & jadwal harian", showAtAbsS: 13.7 },
          ]}
          events={INTERACTIONS.scene2.events}
          cameraKeyframes={[
            { t: 0, zoom: 1.0, fx: 0.5, fy: 0.5 },
            { t: 7.8, zoom: 1.0, fx: 0.5, fy: 0.5 },
            { t: 9.4, zoom: 1.18, fx: 0.4, fy: 0.56 },
            { t: 11.3, zoom: 1.18, fx: 0.4, fy: 0.56 },
          ]}
        />
      </Sequence>

      {/* ADEGAN 3: TRANSAKSI / PEMESANAN (18.40s - 40.60s) */}
      <Sequence from={s(18.4)} durationInFrames={s(22.25)}>
        <ScreenScene
          startAbsS={18.4}
          endAbsS={40.6}
          clipPath={INTERACTIONS.scene3.clip}
          trimBeforeS={0}
          playbackRate={1.0}
          addressLabel="Nucomu Caffe — Menu & Pemesanan"
          barTag="Checkout Live"
          railBadge="03 · PEMESANAN"
          railHeading="Pesan Online"
          railSubtitle="Pilih menu, isi data pemesan, tambah catatan opsional, dan bayar."
          railItems={[
            { label: "Pilih Menu", detail: "Masukkan menu favorit ke keranjang", showAtAbsS: 18.85 },
            { label: "Isi Data", detail: "Nama pemesan, WhatsApp & meja", showAtAbsS: 23.85 },
            { label: "Catatan (Opsional)", detail: "Tulis permintaan khusus jika perlu", showAtAbsS: 28.1 },
            { label: "Bayar", detail: "Pilih QRIS/Tunai & konfirmasi", showAtAbsS: 32.8 },
          ]}
          events={INTERACTIONS.scene3.events}
          cameraKeyframes={[
            { t: 0, zoom: 1.0, fx: 0.5, fy: 0.5 },
            { t: 4.6, zoom: 1.0, fx: 0.5, fy: 0.5 },
            { t: 6.3, zoom: 1.54, fx: 0.9, fy: 0.42 },
            { t: 9.1, zoom: 1.54, fx: 0.9, fy: 0.42 },
            { t: 10.3, zoom: 1.82, fx: 0.9, fy: 0.56 },
            { t: 13.8, zoom: 1.82, fx: 0.9, fy: 0.56 },
            { t: 15.1, zoom: 1.48, fx: 0.9, fy: 0.53 },
            { t: 16.5, zoom: 1.48, fx: 0.9, fy: 0.53 },
            { t: 18.0, zoom: 1.4, fx: 0.9, fy: 0.34 },
            { t: 22.2, zoom: 1.4, fx: 0.9, fy: 0.34 },
          ]}
        >
          {({ absT }) => (
            <OpsionalCallout
              notesBox={notesPos}
              absTimeS={absT}
              startAbsS={28.05}
              endAbsS={32.75}
            />
          )}
        </ScreenScene>
      </Sequence>

      {/* ADEGAN 4: ULASAN & TESTIMONI (40.60s - 53.60s) */}
      <Sequence from={s(40.6)} durationInFrames={s(13.05)}>
        <ScreenScene
          startAbsS={40.6}
          endAbsS={53.6}
          clipPath={INTERACTIONS.scene4.clip}
          trimBeforeS={0}
          playbackRate={1.0}
          addressLabel="Nucomu Caffe — Ulasan & Testimoni"
          barTag="Ulasan Pelanggan"
          railBadge="04 · ULASAN"
          railHeading="Testimoni Kafe"
          railSubtitle="Lihat pengalaman pengunjung dan bagikan kesanmu sendiri."
          railItems={[
            { label: "Lihat Testimoni", detail: "Cerita & foto momen pengunjung", showAtAbsS: 41.05 },
            { label: "Beri Bintang", detail: "Pilih rating 1–5 bintang kepuasan", showAtAbsS: 48.5 },
            { label: "Tulis Kesanmu", detail: "Isi nama, komentar lalu kirim", showAtAbsS: 50.1 },
          ]}
          events={INTERACTIONS.scene4.events}
          cameraKeyframes={[
            { t: 0, zoom: 1.0, fx: 0.5, fy: 0.5 },
            { t: 4.8, zoom: 1.0, fx: 0.5, fy: 0.5 },
            { t: 6.3, zoom: 1.32, fx: 0.5, fy: 0.54 },
            { t: 13.0, zoom: 1.32, fx: 0.5, fy: 0.54 },
          ]}
        />
      </Sequence>

      {/* ADEGAN 5: RESERVASI ACARA (53.60s - 69.60s) */}
      <Sequence from={s(53.6)} durationInFrames={s(16.05)}>
        <ScreenScene
          startAbsS={53.6}
          endAbsS={69.6}
          clipPath={INTERACTIONS.scene5.clip}
          trimBeforeS={0}
          playbackRate={1.0}
          addressLabel="Nucomu Caffe — Reservasi Acara"
          barTag="Halaman Reservasi"
          railBadge="05 · RESERVASI"
          railHeading="Reservasi Acara"
          railSubtitle="Booking meja untuk ulang tahun, arisan, atau kumpul santai."
          railItems={[
            { label: "Reservasi Acara", detail: "Pilih paket dekorasi opsional", showAtAbsS: 59.1 },
            { label: "Pilih Tanggal & Jam", detail: "Isi data, area & jumlah tamu", showAtAbsS: 62.3 },
            { label: "Kirim", detail: "Terhubung langsung ke WhatsApp", showAtAbsS: 67.6 },
          ]}
          events={INTERACTIONS.scene5.events}
          cameraKeyframes={[
            { t: 0, zoom: 1.0, fx: 0.5, fy: 0.5 },
            { t: 5.0, zoom: 1.0, fx: 0.5, fy: 0.5 },
            { t: 6.5, zoom: 1.2, fx: 0.5, fy: 0.45 },
            { t: 12.6, zoom: 1.2, fx: 0.5, fy: 0.45 },
            { t: 14.2, zoom: 1.15, fx: 0.5, fy: 0.72 },
            { t: 16.0, zoom: 1.15, fx: 0.5, fy: 0.72 },
          ]}
        />
      </Sequence>

      {/* ADEGAN 6: PENUTUP (69.60s - 76.20s) */}
      <Sequence from={s(69.6)} durationInFrames={s(6.6)}>
        <OutroScene durationS={6.6} />
      </Sequence>

      {/* Synchronized Indonesian Subtitles across full timeline */}
      <SubtitleBar cues={CUES} />
    </AbsoluteFill>
  );
};
