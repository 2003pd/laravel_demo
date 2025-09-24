<h1 id="typing-text" class="text-4xl font-bold leading-[5rem] tracking-[-0.02em]">
</h1>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const text = "✨ “I’m Priyanka Dhusiya, a B.Tech CSE student passionate about tech and innovation.";
        const typingElement = document.getElementById("typing-text");
        let i = 0;

        function typeWriter() {
            if (i < text.length) {
                typingElement.textContent += text.charAt(i);
                i++;
                setTimeout(typeWriter, 100); // typing speed in ms
            }
        }

        typeWriter();
    });
</script>
