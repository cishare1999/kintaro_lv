$(function () {
    $(".slider")
        // 最初のスライドに"add-animation"のclassを付ける(data-slick-index="0"が最初のスライドを指す)
        .on("init", function () {
            $('.slick-slide[data-slick-index="0"]').addClass("add-animation");
        })
        // 通常のオプション
        .slick({
            autoplay: true, // 自動再生ON
            fade: true, // フェードON
            arrows: false, // 矢印OFF
            speed: 2000, // スライド、フェードアニメーションの速度2000ミリ秒
            autoplaySpeed: 4000, // 自動再生速度4000ミリ秒
            pauseOnFocus: false, // フォーカスで一時停止OFF
            pauseOnHover: false, // マウスホバーで一時停止OFF
        })
        .on({
            // スライドが移動する前に発生するイベント
            beforeChange: function (event, slick, currentSlide, nextSlide) {
                // 表示されているスライドに"add-animation"のclassをつける
                $(".slick-slide", this).eq(nextSlide).addClass("add-animation");
                // あとで"add-animation"のclassを消すための"remove-animation"classを付ける
                $(".slick-slide", this).eq(currentSlide).addClass("remove-animation");
            },
            // スライドが移動した後に発生するイベント
            afterChange: function () {
                // 表示していないスライドはアニメーションのclassを外す
                $(".remove-animation", this).removeClass(
                    "remove-animation add-animation"
                );
            },
        });

    //シングルページ上部画像の設定
    $('.gallery').slick({
        infinite: true, //スライドをループさせるかどうか。初期値はtrue。
        fade: true, //フェードの有効化
        arrows: true,//左右の矢印あり
        prevArrow: '<div class="slick-prev"></div>',//矢印部分PreviewのHTMLを変更
        nextArrow: '<div class="slick-next"></div>',//矢印部分NextのHTMLを変更
    });

    //シングルページ選択画像の設定
    $('.choice-btn').slick({
        infinite: true, //スライドをループさせるかどうか。初期値はtrue。
        slidesToShow: 4, //表示させるスライドの数
        focusOnSelect: true, //フォーカスの有効化
        asNavFor: '.gallery', //連動させるスライドショーのクラス名
    });

    //シングルページ下の選択画像をスライドさせずに連動して変更させる設定。
    $('.gallery').on('beforeChange', function (event, slick, currentSlide, nextSlide) {
        var index = nextSlide; //次のスライド番号
        //サムネイルのslick-currentを削除し次のスライド要素にslick-currentを追加
        $(".choice-btn .slick-slide").removeClass("slick-current").eq(index).addClass("slick-current");
    });
});

jQuery(function ($) {
    var fadeIn = $('.fade-in');
    $(window).scroll(function () {
        $(fadeIn).each(function () {
            var offset = $(this).offset().top;
            var scroll = $(window).scrollTop();
            var windowHeight = $(window).height();
            if (scroll > offset - windowHeight + 150) {
                $(this).addClass("scroll-in");
            }
        });
    });
});

/////////////検索機能/////////////////

/**
 * アニメーションの時間とイージング
 */
const animTiming = {
    duration: 400,
    easing: "ease-out"
};

/**
 * アコーディオンを閉じるときのキーフレーム
 */
const closingAnimKeyframes = (content) => [
    {
        height: content.offsetHeight + 'px', // height: "auto"だとうまく計算されないため要素の高さを指定する
        opacity: 1,
    }, {
        height: 0,
        opacity: 0,
    }
];

/**
 * アコーディオンを開くときのキーフレーム
 */
const openingAnimKeyframes = (content) => [
    {
        height: 0,
        opacity: 0,
    }, {
        height: content.offsetHeight + 'px',
        opacity: 1,
    }
];

// const details = document.querySelector(".js-details");
// const summary = document.querySelector(".js-summary");

// summary.addEventListener("click", (event) => {
//     // 連打防止用。アニメーション中だったらクリックイベントを受け付けないでリターンする
//     if (details.dataset.animStatus === "running") {
//         return;
//     }

//     // detailsのopen属性を判定
//     if (details.open) {
//         // ...略
//         // アニメーション実行中用の値を付与
//         details.dataset.animStatus = "running";

//         closingAnim.onfinish = () => {
//             // アニメーションの完了後に値を取り除く
//             details.dataset.animStatus = "";
//         };
//     } else {
//         // ...略
//         // アニメーション実行中用の値を付与
//         details.dataset.animStatus = "running";

//         openingAnim.onfinish = () => {
//             // アニメーションの完了後に値を取り除く
//             details.dataset.animStatus = "";
//         };
//     }
// });