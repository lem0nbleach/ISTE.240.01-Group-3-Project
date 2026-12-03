<button class="content-box quiz quiz-launch" type="button" data-quiz-open="ssh-quiz" disabled>
    <span class="quiz-eyebrow">Check your understanding</span>
    <span class="quiz-launch-title">Ready for the SSH quiz?</span>
    <span class="quiz-launch-description">Test what you learned with three quick questions.</span>
    <span class="quiz-launch-action">Take the quiz &rarr;</span>
</button>

<dialog class="content-box quiz quiz-dialog" id="ssh-quiz">

    <div class="quiz-dialog-header">
        <button class="quiz-button quiz-button-secondary quiz-close" type="button" data-quiz-close autofocus>Close &times;</button>
    </div>

    <form class="quiz-form" data-quiz>

        <fieldset class="quiz-question" data-answer="secure">
            <legend>1. What does SSH let you do?</legend>
            <label class="quiz-option">
                <input type="radio" name="ssh-purpose" value="local" required>
                <span>Create a new folder on your own computer.</span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="ssh-purpose" value="secure" required>
                <span>Securely connect to and use a remote system.</span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="ssh-purpose" value="permissions" required>
                <span>Change a file's permissions.</span>
            </label>

            <p class="quiz-feedback" hidden><strong data-quiz-verdict></strong> SSH provides secure remote access to another system.</p>
        </fieldset>

        <fieldset class="quiz-question" data-answer="connect">
            <legend>2. Which command connects as <code>student</code> to <code>banjo.rit.edu</code>?</legend>

            <label class="quiz-option">
                <input type="radio" name="ssh-connect" value="reversed" required>
                <span><code>ssh banjo.rit.edu@student</code></span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="ssh-connect" value="cd" required>
                <span><code>cd student@banjo.rit.edu</code></span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="ssh-connect" value="connect" required>
                <span><code>ssh student@banjo.rit.edu</code></span>
            </label>

            <p class="quiz-feedback" hidden><strong data-quiz-verdict></strong> Use <code>ssh user@hostname</code>: the username comes before <code>@</code> and the server comes after it.</p>
        </fieldset>

        <fieldset class="quiz-question" data-answer="exit">
            <legend>3. How do you close your SSH session?</legend>

            <label class="quiz-option">
                <input type="radio" name="ssh-exit" value="exit" required>
                <span>Run <code>exit</code>.</span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="ssh-exit" value="ls" required>
                <span>Run <code>ls</code>.</span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="ssh-exit" value="cd" required>
                <span>Run <code>cd ..</code>.</span>
            </label>
            
            <p class="quiz-feedback" hidden><strong data-quiz-verdict></strong> The <code>exit</code> command ends the remote session. <code>ls</code> lists files, and <code>cd ..</code> moves to the parent directory.</p>
        </fieldset>

        <div class="quiz-actions">
            <button class="quiz-button" type="submit" disabled>Check answers</button>
            <button class="quiz-button quiz-button-secondary" type="reset" hidden>Try again</button>
        </div>

        <p class="quiz-result" role="status"></p>
    </form>
    
</dialog>
