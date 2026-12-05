import React, { useRef } from "react";

export default function ReelsSection() {
  const rowRef = useRef(null);

  const videos = [
    "/images/SaveGram.App_AQOoLDltOkOWS0csryIQZbNEfPkhnExomOkWb86WV3cfmhPN3dWHFmMqdR53nKEQ08OlnPg_Pjsygmn9mWfoNsyej45h-w1wkDR81KU-1.mp4",
    "/images/SaveGram.App_AQM1wromxvbmNvMP8lIkdFA0E4eLFXrIrFF9XObL7vatdNpW61AhJyTbUr0StsRfKOmapfQ1FBqSc66OTKUnc9WzTh7pJ5zeRsIjKaQ.mp4",
    "/images/SaveGram.App_AQPTvPE_6znXc4S9MTa0igDdrxu1cBmoZptoV_F7CLDvzGNf8gQkcwRFNymMklC61qzawSBVxToPIekH5DOwPx8RYByhG8ODWEjQSrs.mp4",
    "/images/SaveGram.App_AQOVU_5pTdPE2E9myPdMWfpFhpeuwCgxRMBwqzp0SChcrv1tX9dno5EDCzZqEif3pbzxx9o9cHot8fIaIpW2_Qeq72g3D-PEPwOmfPA.mp4",
    "/images/SaveGram.App_AQMpsVyjlrEKEJx2YVh00Z7PHFoQ7JWMYw49gDal6MwZax8kFP4k5iIXV4kxJCsrEePboOHvueAvERhl7DqvxINL.mp4",
    "/images/SaveGram.App_AQMxMNUcyrPihoEbYaGEAKU92rXhCZozQuFTTPseCEzJgGjsqPwkSp4K0OavU56mh8IQTeOC9MWPb43IYY7KmldHH2RcLZOI8f-k89g.mp4",
    "/images/SaveGram.App_AQNP4URmuu4bc3pDZHRcR9s0tL6B6loQMpDsgOH-UFOpZUQVkiHYXis29oH_KoqNLUzKcjxIS81kFOl0Gx5OxYOSwDKaaeDg6vMolpc.mp4",
    "/images/SaveGram.App_AQMPM4nyACFwuorUFvwFyQpKC_HE006pq2v4bXukUYtrAEuSE9ca6spia4_IjPIROLdeglHdsAktJ3FN4j9jukJy.mp4",
    "/images/SaveGram.App_AQOzjMZbrPWbDtb0MlclHbkx_KoXmT_5a8n6LzxMP4IokdCRPgkfPsBxKyExuQdtrRXXERDHouWxNk94xunmcxef2gPBo-QDo2UW_uE.mp4",
    "/images/SaveGram.App_AQMLW008Xwss_ptkBZe0e5qoU3-ztmf5mvtFDswL5ik0UgI8My71vVmWpq-d3FxftPsItuy2NfCroIPtf3GBGFSwLMAD6foHakaCgBw.mp4"
  ];

  return (
    <section className="reel-isolated-section">
      <style>{`
        .reel-isolated-section {
          width: 100%;
          background: #000000;
          padding: 60px 0 70px;
          overflow: hidden;
        }
        .reel-isolated {
          max-width: 1400px;
          margin: 0 auto;
          padding: 0 20px;
          box-sizing: border-box;
        }
        .reel-title {
          color: #ffffff;
          font-size: clamp(28px, 4vw, 42px);
          font-weight: 800;
          margin-bottom: 32px;
          text-align: left;
          letter-spacing: -0.5px;
        }
        .reel-row {
          display: flex;
          gap: 20px;
          overflow-x: auto;
          scroll-behavior: smooth;
          scrollbar-width: thin;
          scrollbar-color: #fdb403 #222;
          padding-bottom: 16px;
        }
        .reel-row::-webkit-scrollbar {
          height: 6px;
        }
        .reel-row::-webkit-scrollbar-track {
          background: #1a1a1a;
          border-radius: 4px;
        }
        .reel-row::-webkit-scrollbar-thumb {
          background: #fdb403;
          border-radius: 4px;
        }
        .reel-card {
          flex: 0 0 260px;
          height: 460px;
          border-radius: 20px;
          overflow: hidden;
          background: #111;
          position: relative;
          box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
          transition: transform 0.3s ease;
        }
        .reel-card:hover {
          transform: translateY(-6px);
        }
        .reel-card video {
          width: 100%;
          height: 100%;
          object-fit: cover;
          display: block;
        }
        @media (max-width: 600px) {
          .reel-card {
            flex: 0 0 200px;
            height: 360px;
            border-radius: 16px;
          }
        }
      `}</style>
      <div className="reel-isolated">
        <h2 className="reel-title">Vibe with Us</h2>
        <div className="reel-row" ref={rowRef}>
          {videos.map((src, idx) => (
            <div className="reel-card" key={idx}>
              <video
                src={src}
                muted
                autoPlay
                loop
                playsInline
                disablePictureInPicture
              />
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}
