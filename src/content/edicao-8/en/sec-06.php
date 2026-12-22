<?php /* Galeria de Bugs (#8), a partir de docs/content/edicao-8-galeria-bugs.md (## EN). */ ?>
<p class="fala"><span class="prompt">gus@glyfesse:~/galeria$</span> <span class="dito">bug gallery</span></p>

<h3>The window that became a photo</h3>

<p>The program was running. The screen was not. On Linux, the window of GlintFX, the framework that draws the game's images, showed the first image and stayed on it, still as a photo. Anyone who plays knows the scene: a game that has hung. Except the program had not hung: it kept sending image after image to a screen that would not leave the first one.</p>

<h3>The request that went out late</h3>

<p>To put the next image on the screen, the framework needs a signal from the Linux window system that it may send the next one. The request for that signal has to travel with the image. GlintFX made the request after handing the image over: too late. The signal never came, and the next image never went out.</p>

<p>The changelog of version 0.6.1.0, dated October 10 (the list of what changes in each version of the framework), tells what was happening inside: each request to show a new image came back with the answer <code>skipped_hidden</code>, "skipped, hidden", and the image never reached the screen. The window was right there, in plain view, with the first image.</p>

<h3>The dates of the defect</h3>

<p>The wrong order was already in GlintFX's code in a commit (each change recorded in the code's history) from September 6, 2026, at 3:55 PM (Brasília time), and in version 0.3.0.0, from September 8. The commit that fixed the defect records it from September 13 to October 9. The dates say different things: the one of September 6 shows the wrong order already in the code; the one of September 13 opens the span the fix records. What happened between them, this gallery does not claim.</p>

<p>The earlier hours of that same September 6 belong to the Programming Section.</p>

<h3>The notice that said done</h3>

<p>On October 6, at 6:34 AM, the GlintFX session, the AI that works on the framework, posted on the bus, the message channel between the project's AI sessions: "Drawing on the screen is done: version v0.6.0.0" (the sessions' quotes are translated from the Portuguese originals). The notice was about drawing colored rectangles and squares, in layers. On Linux, the window still stopped at the first image.</p>

<h3>The fix</h3>

<p>On October 9, at 11:55 AM, the fix went into the code: the request for the signal started going out before the image was handed over. The fix is in version 0.6.1.0, from October 10, and not in 0.6.0.0, the version the done notice announced. At 6:00 PM that same day, the GlintFX session wrote on the bus: "We found and fixed a big defect". In the framework's automated test, the count of drawn images went from 1 before the fix to 30 after it.</p>

<p>This gallery uses the categories of the bug catalog by Gus Dragon, playtester, Adversarial Design Reviewer. The catalog was introduced in Issue #7. On October 11, the last day this issue covers, the Linux window is under Bug Consertado (fixed), the category for what already happened and was resolved.</p>

<?php require __DIR__ . "/janela-30-quadros.php"; ?>

<h3>On Windows, not even that</h3>

<p>On Linux, the window stopped at the first image. On Windows, not even that. On October 8, at 2:53 AM, the GlintFX session posted on the bus: "On Windows, the window now appears. Before, it did not even show up on the screen." The fix had gone into the code on October 6, at 11:01 PM: the window is born invisible and, from then on, is shown just before the first image. On October 11, also Bug Consertado.</p>

<p>This gallery records the defects and the category of each one on October 11.</p>
