import { Composition } from "remotion";
import { NucomuTutorial } from "./NucomuTutorial";
import timelineRaw from "./timeline_manifest.json";
import { VIDEO_FPS, VIDEO_HEIGHT, VIDEO_WIDTH } from "./theme";

export const RemotionRoot: React.FC = () => {
  return (
    <>
      <Composition
        id="NucomuTutorial"
        component={NucomuTutorial}
        durationInFrames={timelineRaw.total_frames}
        fps={VIDEO_FPS}
        width={VIDEO_WIDTH}
        height={VIDEO_HEIGHT}
        defaultProps={{}}
      />
    </>
  );
};
