<button class="content-box quiz quiz-launch" type="button" data-quiz-open="basics-quiz" disabled>
    <span class="quiz-eyebrow">Check your understanding</span>
    <span class="quiz-launch-title">Ready for the Basics quiz?</span>
    <span class="quiz-launch-description">Test what you learned with three quick questions.</span>
    <span class="quiz-launch-action">Take the quiz &rarr;</span>
</button>

<dialog class="content-box quiz quiz-dialog" id="basics-quiz">

    <div class="quiz-dialog-header">
        <button class="quiz-button quiz-button-secondary quiz-close" type="button" data-quiz-close autofocus>Close &times;</button>
    </div>

    <form class="quiz-form" data-quiz>

        <fieldset class="quiz-question" data-answer="absolute">
            <legend>1. Which of these is an absolute path?</legend>
            <label class="quiz-option">
                <input type="radio" name="basics-path" value="relative" required>
                <span><code>documents/file.txt</code></span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="basics-path" value="absolute" required>
                <span><code>/home/user/documents/file.txt</code></span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="basics-path" value="parent" required>
                <span><code>../file.txt</code></span>
            </label>

            <p class="quiz-feedback" hidden><strong data-quiz-verdict></strong> An absolute path starts at the root directory, <code>/</code>, and gives the full path to a file or directory. The other paths are relative to the current directory; <code>..</code> refers to its parent directory.</p>
        </fieldset>

        <fieldset class="quiz-question" data-answer="mkdir">
            <legend>2. You are in the music directory. Which command creates a new directory named <code>albums</code> inside it?</legend>

            <label class="quiz-option">
                <input type="radio" name="basics-directory" value="cd" required>
                <span><code>cd albums</code></span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="basics-directory" value="touch" required>
                <span><code>touch albums</code></span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="basics-directory" value="mkdir" required>
                <span><code>mkdir albums</code></span>
            </label>

            <p class="quiz-feedback" hidden><strong data-quiz-verdict></strong> Use <code>mkdir albums</code> to create the directory. <code>cd</code> changes directories, while <code>touch</code> can create an empty file. Run <code>ls</code> to see your new directory.</p>
        </fieldset>

        <fieldset class="quiz-question" data-answer="cp">
            <legend>3. Your current directory contains <code>newfile.txt</code> and a <code>documents</code> directory. Which command copies the file into <code>documents</code> while keeping the original?</legend>

            <label class="quiz-option">
                <input type="radio" name="basics-copy" value="cp" required>
                <span><code>cp newfile.txt documents/</code></span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="basics-copy" value="mv" required>
                <span><code>mv newfile.txt documents/</code></span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="basics-copy" value="touch" required>
                <span><code>touch documents/newfile.txt</code></span>
            </label>
            
            <p class="quiz-feedback" hidden><strong data-quiz-verdict></strong> Use <code>cp &lt;source&gt; &lt;destination&gt;</code> to copy a file and keep the original. <code>mv</code> moves or renames a file, while <code>touch</code> can create an empty file but does not copy its contents.</p>
        </fieldset>

        <div class="quiz-actions">
            <button class="quiz-button" type="submit" disabled>Check answers</button>
            <button class="quiz-button quiz-button-secondary" type="reset" hidden>Try again</button>
        </div>

        <p class="quiz-result" role="status"></p>
    </form>
    
</dialog>
