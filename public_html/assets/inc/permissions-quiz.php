<button class="content-box quiz quiz-launch" type="button" data-quiz-open="permissions-quiz" disabled>
    <span class="quiz-eyebrow">Check your understanding</span>
    <span class="quiz-launch-title">Ready for the Permissions quiz?</span>
    <span class="quiz-launch-description">Test what you learned with three quick questions.</span>
    <span class="quiz-launch-action">Take the quiz &rarr;</span>
</button>

<dialog class="content-box quiz quiz-dialog" id="permissions-quiz">

    <div class="quiz-dialog-header">
        <button class="quiz-button quiz-button-secondary quiz-close" type="button" data-quiz-close autofocus>Close &times;</button>
    </div>

    <form class="quiz-form" data-quiz>

        <fieldset class="quiz-question" data-answer="long-list">
            <legend>1. Which command displays a detailed file listing, including permissions?</legend>
            <label class="quiz-option">
                <input type="radio" name="permissions-list" value="pwd" required>
                <span><code>pwd</code></span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="permissions-list" value="long-list" required>
                <span><code>ls -l</code></span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="permissions-list" value="cd" required>
                <span><code>cd ..</code></span>
            </label>

            <p class="quiz-feedback" hidden><strong data-quiz-verdict></strong> Use <code>ls -l</code> to display a detailed listing. The first column shows the file type and the permissions for the owner, group, and other users.</p>
        </fieldset>

        <fieldset class="quiz-question" data-answer="read-execute">
            <legend>2. A file has permissions <code>-rwxr-xr--</code>. What can users in its group do?</legend>

            <label class="quiz-option">
                <input type="radio" name="permissions-group" value="read-write-execute" required>
                <span>Read, modify, and execute the file.</span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="permissions-group" value="read-only" required>
                <span>Only read the file.</span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="permissions-group" value="read-execute" required>
                <span>Read and execute the file, but not modify it.</span>
            </label>

            <p class="quiz-feedback" hidden><strong data-quiz-verdict></strong> After the file type, permissions appear in three sets: owner, group, and other users. The group's set is <code>r-x</code>, which grants read and execute permissions without write permission.</p>
        </fieldset>

        <fieldset class="quiz-question" data-answer="755">
            <legend>3. Which command gives the owner read, write, and execute permissions on <code>my-script.sh</code>, and gives the group and other users read and execute permissions?</legend>

            <label class="quiz-option">
                <input type="radio" name="permissions-chmod" value="755" required>
                <span><code>chmod 755 my-script.sh</code></span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="permissions-chmod" value="644" required>
                <span><code>chmod 644 my-script.sh</code></span>
            </label>

            <label class="quiz-option">
                <input type="radio" name="permissions-chmod" value="777" required>
                <span><code>chmod 777 my-script.sh</code></span>
            </label>
            
            <p class="quiz-feedback" hidden><strong data-quiz-verdict></strong> Read is 4, write is 2, and execute is 1. The owner needs <code>4 + 2 + 1 = 7</code>, while the group and other users each need <code>4 + 1 = 5</code>, giving <code>755</code>.</p>
        </fieldset>

        <div class="quiz-actions">
            <button class="quiz-button" type="submit" disabled>Check answers</button>
            <button class="quiz-button quiz-button-secondary" type="reset" hidden>Try again</button>
        </div>

        <p class="quiz-result" role="status"></p>
    </form>
    
</dialog>
