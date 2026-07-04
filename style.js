

const button = document.querySelector("button");
const footer = document.querySelector("footer");

// 色の配列
const colors = ["blue", "red", "yellow", "gray"];

// 現在の色
let currentIndex = 0;

// ボタンクリックで背景色変更
button.addEventListener("click", function () {

    footer.style.backgroundColor = colors[currentIndex];

    currentIndex = (currentIndex + 1) % colors.length;

});

document.addEventListener("DOMContentLoaded", function () {

    const form = document.querySelector("form");

    form.addEventListener("submit", function (e) {

        const name = document.getElementById("name").value.trim();
        const companyName = document.getElementById("companyName").value.trim();
        const email = document.getElementById("email").value.trim();
        const age = document.getElementById("age").value.trim();
        const message = document.getElementById("message").value.trim();

        if (
            name === "" ||
            companyName === "" ||
            email === "" ||
            age === "" ||
            message === ""
        ) {

            alert("必須項目が未入力です。入力内容をご確認ください。");
            e.preventDefault();

        } else {

            const result = confirm(
              "下記の内容を本当に送信しますか？\n\n" +
              "お名前➡ " + name + "\n" +
              "会社名➡ " + companyName + "\n" +
              "メールアドレス➡ " + email + "\n" +
              "年齢➡ " + age + "\n" +
              "お問い合わせ内容➡ " + message
            );

            if (!result) {
            e.preventDefault();
            }

        }

    });

});