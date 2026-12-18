<?php
// gallery.php
include 'header.php';
?>

<main id="main-content" class="container" style="padding: 2rem 1rem;">
    <section aria-labelledby="gallery-heading">
        <h1 id="gallery-heading">Campus Gallery &amp; Moments</h1>
        <p>A collection of lightweight, compressed student life snapshots and short campus media designed for fast loading on low-bandwidth connections (SDG 9.c).</p>

        <!-- Image Grid (6 Compressed Images with Alt Text & Lazy Loading) -->
        <div class="gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.5rem; margin-top: 1.5rem;">
            
            <figure style="margin: 0; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background: #fff;">
                <img src="images/campus_library.webp" alt="Students studying quietly at the main university library reading hall" loading="lazy" width="400" height="250" style="width: 100%; height: 200px; object-fit: cover;">
                <figcaption style="padding: 0.75rem; font-size: 0.95rem;">Morning study session at the main library.</figcaption>
            </figure>

            <figure style="margin: 0; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background: #fff;">
                <img src="images/budget_food.webp" alt="Affordable student lunch meal served at the campus cafe" loading="lazy" width="400" height="250" style="width: 100%; height: 200px; object-fit: cover;">
                <figcaption style="padding: 0.75rem; font-size: 0.95rem;">Budget-friendly lunch at the student cafe.</figcaption>
            </figure>

            <figure style="margin: 0; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background: #fff;">
                <img src="images/oku_ramp.webp" alt="Accessible wheelchair ramp leading into the faculty building entrance" loading="lazy" width="400" height="250" style="width: 100%; height: 200px; object-fit: cover;">
                <figcaption style="padding: 0.75rem; font-size: 0.95rem;">OKU-friendly access ramp at the faculty entrance.</figcaption>
            </figure>

            <figure style="margin: 0; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background: #fff;">
                <img src="images/study_group.webp" alt="Group of seven university students collaborating on a web development project" loading="lazy" width="400" height="250" style="width: 100%; height: 200px; object-fit: cover;">
                <figcaption style="padding: 0.75rem; font-size: 0.95rem;">Team brainstorming for our BIC21203 project.</figcaption>
            </figure>

            <figure style="margin: 0; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background: #fff;">
                <img src="images/campus_evening.webp" alt="Evening sunset view along the campus walkway with street lamps turned on" loading="lazy" width="400" height="250" style="width: 100%; height: 200px; object-fit: cover;">
                <figcaption style="padding: 0.75rem; font-size: 0.95rem;">Evening walk back to the residential college.</figcaption>
            </figure>

            <figure style="margin: 0; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background: #fff;">
                <img src="images/coding_desk.webp" alt="Laptop displaying HTML and CSS code beside a notebook and cup of coffee" loading="lazy" width="400" height="250" style="width: 100%; height: 200px; object-fit: cover;">
                <figcaption style="padding: 0.75rem; font-size: 0.95rem;">Late-night coding session before submission.</figcaption>
            </figure>

        </div>
    </section>

    <!-- Multimedia Section: Short Video & Audio -->
    <section aria-labelledby="media-heading" style="margin-top: 3rem;">
        <h2 id="media-heading">Campus Video &amp; Audio Clips</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-top: 1rem;">
            
            <!-- Short Video -->
            <div style="border: 1px solid #ddd; border-radius: 8px; padding: 1rem; background: #fff;">
                <h3>A Quick Walk Through Campus (Video)</h3>
                <video controls preload="none" poster="images/campus_evening.webp" style="width: 100%; border-radius: 4px;" aria-label="Short campus walk video">
                    <source src="media/campus_walk.mp4" type="video/mp4">
                    <track src="media/campus_captions.vtt" kind="captions" srclang="en" label="English" default>
                    Your browser does not support the video tag.
                </video>
                <p style="font-size: 0.9rem; margin-top: 0.5rem;"><em>Tip: Video uses <code>preload="none"</code> to save mobile data.</em></p>
            </div>

            <!-- Short Audio -->
            <div style="border: 1px solid #ddd; border-radius: 8px; padding: 1rem; background: #fff;">
                <h3>Student Study Ambience &amp; Voice Note (Audio)</h3>
                <audio controls preload="none" style="width: 100%; margin-top: 0.5rem;" aria-label="Audio reflection on campus life">
                    <source src="media/campus_reflection.mp3" type="audio/mpeg">
                    Your browser does not support the audio element.
                </audio>
                <p style="font-size: 0.9rem; margin-top: 0.5rem;"><strong>Transcript:</strong> "Welcome to our A Day in My Life blog. In this clip, we share how accessible campus spaces help students stay focused."</p>
            </div>

        </div>
    </section>
</main>

<?php include 'footer.php'; ?>