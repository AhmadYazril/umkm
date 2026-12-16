import { AbsoluteFill } from "remotion";

export type NucomuTutorialProps = Record<string, never>;

export const NucomuTutorialPlaceholder: React.FC<NucomuTutorialProps> = () => {
  return <AbsoluteFill style={{ backgroundColor: "#0f0f0f" }} />;
};
