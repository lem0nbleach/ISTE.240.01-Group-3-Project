<button class="content-box quiz quiz-launch" type="button" data-quiz-open="apps-tools-quiz" disabled>
    <span class="quiz-eyebrow">Check your understanding</span>
    <span class="quiz-launch-title">Ready for the Apps &amp; Tools quiz?</span>
    <span class="quiz-launch-description">Test what you learned with three quick questions.</span>
    <span class="quiz-launch-action">Take the quiz &rarr;</span>
</button>

<dialog class="content-box quiz quiz-dialog" id="apps-tools-quiz">

    <div class="quiz-dialog-header">
        <button class="quiz-button quiz-button-secondary quiz-close" type="button" data-quiz-close autofocus>Close &times;</button>
    </div>

    <form class="quiz-form" data-quiz>

        <fieldset class="quiz-question" data-answer="get">
            <legend>1. During an SFTP session, which command downloads <code>remote-file.txt</code> to your computer under the same name?</legend>
            <label class="quiz-option">
                <input type="radio" name="apps-tools-download" value="put" required>
                <span><code>put remote-file.txt</code></span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="apps-tools-download" value="get" required>
                <span><code>get remote-file.txt</code></span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="apps-tools-download" value="ls" required>
                <span><code>ls</code></span>
            </label>

            <p class="quiz-feedback" hidden><strong data-quiz-verdict></strong> Use <code>get remote-file.txt</code> to download the file. Leaving out the optional local filename keeps its original name. <code>put</code> uploads files, while <code>ls</code> lists files in the current remote directory.</p>
        </fieldset>

        <fieldset class="quiz-question" data-answer="put">
            <legend>2. During an SFTP session, which command uploads <code>local-file.txt</code> with the remote name <code>new-remote-file.txt</code>?</legend>

            <label class="quiz-option">
                <input type="radio" name="apps-tools-upload" value="get" required>
                <span><code>get local-file.txt new-remote-file.txt</code></span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="apps-tools-upload" value="reversed" required>
                <span><code>put new-remote-file.txt local-file.txt</code></span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="apps-tools-upload" value="put" required>
                <span><code>put local-file.txt new-remote-file.txt</code></span>
            </label>

            <p class="quiz-feedback" hidden><strong data-quiz-verdict></strong> Use <code>put local-filename new-remote-filename</code> to upload a file with a different remote name. The local source comes first and the remote destination comes second.</p>
        </fieldset>

        <fieldset class="quiz-question" data-answer="editor">
            <legend>3. What is nano used for?</legend>

            <label class="quiz-option">
                <input type="radio" name="apps-tools-nano" value="editor" required>
                <span>Create, view, and edit text files in the terminal.</span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="apps-tools-nano" value="transfer" required>
                <span>Upload and download files between computers.</span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="apps-tools-nano" value="permissions" required>
                <span>Change file and directory permissions.</span>
            </label>
            
            <p class="quiz-feedback" hidden><strong data-quiz-verdict></strong> Nano is a terminal based text editor for creating, viewing, and editing text files. SFTP transfers files between computers, while <code>chmod</code> changes permissions.</p>
        </fieldset>

        <div class="quiz-actions">
            <button class="quiz-button" type="submit" disabled>Check answers</button>
            <button class="quiz-button quiz-button-secondary" type="reset" hidden>Try again</button>
        </div>

        <p class="quiz-result" role="status"></p>
    </form>
    
</dialog>
