<?php include 'navigation.php'; ?>
    <div class="container py-5">
        <h1 class="mb-4">Computer Architecture Exam</h1>
        <form id="architectureExam" action="submit_exam.php" method="POST">
            <!-- One-word questions -->
            <div class="mb-3">
                <label for="q1" class="form-label">Question 1: What is the brain of the computer?</label>
                <input type="text" class="form-control" id="q1" name="q1" required>
            </div>
            <div class="mb-3">
                <label for="q2" class="form-label">Question 2: Which memory is volatile?</label>
                <input type="text" class="form-control" id="q2" name="q2" required>
            </div>
            <div class="mb-3">
                <label for="q3" class="form-label">Question 3: What is the smallest unit of data in a computer?</label>
                <input type="text" class="form-control" id="q3" name="q3" required>
            </div>
            <div class="mb-3">
                <label for="q4" class="form-label">Question 4: What is the full form of ALU?</label>
                <input type="text" class="form-control" id="q4" name="q4" required>
            </div>
            <div class="mb-3">
                <label for="q5" class="form-label">Question 5: What does CPU stand for?</label>
                <input type="text" class="form-control" id="q5" name="q5" required>
            </div>
            <div class="mb-3">
                <label for="q6" class="form-label">Question 6: Which type of memory is the fastest?</label>
                <input type="text" class="form-control" id="q6" name="q6" required>
            </div>
            <div class="mb-3">
                <label for="q7" class="form-label">Question 7: Which unit controls data flow in the CPU?</label>
                <input type="text" class="form-control" id="q7" name="q7" required>
            </div>
            <div class="mb-3">
                <label for="q8" class="form-label">Question 8: What is the binary representation of 2?</label>
                <input type="text" class="form-control" id="q8" name="q8" required>
            </div>
            <div class="mb-3">
                <label for="q9" class="form-label">Question 9: Which unit performs calculations in the CPU?</label>
                <input type="text" class="form-control" id="q9" name="q9" required>
            </div>
            <div class="mb-3">
                <label for="q10" class="form-label">Question 10: What does ROM stand for?</label>
                <input type="text" class="form-control" id="q10" name="q10" required>
            </div>
            <div class="mb-3">
                <label for="q11" class="form-label">Question 11: What does RAM stand for?</label>
                <input type="text" class="form-control" id="q11" name="q11" required>
            </div>
            <div class="mb-3">
                <label for="q12" class="form-label">Question 12: What is the default base of binary numbers?</label>
                <input type="text" class="form-control" id="q12" name="q12" required>
            </div>
            <div class="mb-3">
                <label for="q13" class="form-label">Question 13: What does 'RISC' stand for?</label>
                <input type="text" class="form-control" id="q13" name="q13" required>
            </div>
            <div class="mb-3">
                <label for="q14" class="form-label">Question 14: What does 'CISC' stand for?</label>
                <input type="text" class="form-control" id="q14" name="q14" required>
            </div>
            <div class="mb-3">
                <label for="q15" class="form-label">Question 15: What is used to measure CPU speed?</label>
                <input type="text" class="form-control" id="q15" name="q15" required>
            </div>
            <div class="mb-3">
                <label for="q16" class="form-label">Question 16: Which bus transfers data between CPU and memory?</label>
                <input type="text" class="form-control" id="q16" name="q16" required>
            </div>
            <div class="mb-3">
                <label for="q17" class="form-label">Question 17: What does DMA stand for?</label>
                <input type="text" class="form-control" id="q17" name="q17" required>
            </div>
            <div class="mb-3">
                <label for="q18" class="form-label">Question 18: What does BIOS stand for?</label>
                <input type="text" class="form-control" id="q18" name="q18" required>
            </div>
            <div class="mb-3">
                <label for="q19" class="form-label">Question 19: What does GPU stand for?</label>
                <input type="text" class="form-control" id="q19" name="q19" required>
            </div>
            <div class="mb-3">
                <label for="q20" class="form-label">Question 20: What is the binary equivalent of decimal 10?</label>
                <input type="text" class="form-control" id="q20" name="q20" required>
            </div>
            <!-- Continue this structure up to Question 40 -->

            <!-- Question 40 -->
            <div class="mb-3">
                <label for="q40" class="form-label">Question 40: What is the purpose of a heat sink in a computer?</label>
                <input type="text" class="form-control" id="q40" name="q40" required>
            </div>

            <button type="submit" class="btn btn-primary">Submit Answers</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
