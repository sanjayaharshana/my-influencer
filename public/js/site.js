document.addEventListener("DOMContentLoaded", function () {
    var links = document.querySelectorAll(".nav-links a");
    var currentPath = window.location.pathname;

    links.forEach(function (link) {
        var href = new URL(link.href).pathname;
        if (href === currentPath) {
            link.style.color = "#f0d878";
            link.style.fontWeight = "600";
        }
    });

    var revealElements = document.querySelectorAll(".reveal");
    if ("IntersectionObserver" in window && revealElements.length > 0) {
        var observer = new IntersectionObserver(
            function (entries, obs) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.18 }
        );

        revealElements.forEach(function (element) {
            observer.observe(element);
        });
    } else {
        revealElements.forEach(function (element) {
            element.classList.add("is-visible");
        });
    }

    var stage = document.querySelector(".shuffle-stage");
    if (stage) {
        var cards = Array.prototype.slice.call(stage.querySelectorAll(".shuffle-card"));
        var stackClasses = [
            "shuffle-front",
            "shuffle-mid-right",
            "shuffle-mid-left",
            "shuffle-back-right",
            "shuffle-back-left"
        ];

        var paintStack = function () {
            cards.forEach(function (card, index) {
                card.classList.remove(
                    "shuffle-front",
                    "shuffle-mid-right",
                    "shuffle-mid-left",
                    "shuffle-back-right",
                    "shuffle-back-left"
                );
                card.classList.add(stackClasses[index % stackClasses.length]);
            });
        };

        paintStack();

        setInterval(function () {
            var first = cards.shift();
            cards.push(first);
            paintStack();
        }, 2600);
    }
});
