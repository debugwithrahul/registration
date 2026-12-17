$(document).ready(function () {

    const courseDetails = {
        CSE: "B.E. / B.Tech • Dept. of Computer Science & Engineering",
        AIML: "B.E. / B.Tech • Artificial Intelligence & Machine Learning",
        ISE: "B.E. / B.Tech • Dept. of Information Science & Engineering",
        DS: "B.E. / B.Tech • Computer Science (Data Science Track)",
        CS: "B.E. / B.Tech • Computer Science (Cyber Security Track)",
        ECE: "B.E. / B.Tech • Electronics & Communication Engineering",
        EEE: "B.E. / B.Tech • Electrical & Electronics Engineering",
        ME: "B.E. / B.Tech • Dept. of Mechanical Engineering",
        CV: "B.E. / B.Tech • Dept. of Civil Engineering"
    };

    // Helper: show or clear inline error for a field
    function setError(fieldId, message) {
        const $field = $("#" + fieldId);
        const $err = $("#err-" + fieldId);

        if (message) {
            $field.removeClass("input-valid").addClass("input-error");
            $err.text(message).addClass("visible");
            return false;
        } else {
            $field.removeClass("input-error");
            if (($field.val() || "").trim() !== "") {
                $field.addClass("input-valid");
            } else {
                $field.removeClass("input-valid");
            }
            $err.text("").removeClass("visible");
            return true;
        }
    }

    // Update select placeholder appearance
    function updateSelectStyle($select) {
        if ($select.val() === "") {
            $select.addClass("is-placeholder");
        } else {
            $select.removeClass("is-placeholder");
        }
    }

    $("select").each(function () {
        updateSelectStyle($(this));
    }).on("change", function () {
        updateSelectStyle($(this));
    });

    // Course selection info chip
    $("#course").on("change", function () {
        const code = $(this).val();
        const $chip = $("#course-chip");
        if (code && courseDetails[code]) {
            $chip.text(courseDetails[code]).removeClass("hidden");
        } else {
            $chip.text("").addClass("hidden");
        }
    });

    // Dynamic Nationality "Other" field
    $("#nationality").on("change", function () {
        const val = $(this).val();
        const $wrap = $("#other-nationality-wrap");
        const $otherInput = $("#other_nationality");

        if (val === "Other") {
            $wrap.removeClass("hidden");
            $otherInput.prop("required", true);
        } else {
            $wrap.addClass("hidden");
            $otherInput.prop("required", false).val("").removeClass("input-valid input-error");
            $("#err-other_nationality").text("").removeClass("visible");
        }
        updateProgress();
    });

    // Dynamic Semester options based on Admission Type
    $("#admission_type").on("change", function () {
        const type = $(this).val();
        const $semester = $("#semester");
        const $hint = $("#semester-hint");

        if (type === "Lateral") {
            $semester.find("option[value='1st'], option[value='2nd']").prop("disabled", true);
            if ($semester.val() === "1st" || $semester.val() === "2nd") {
                $semester.val("").removeClass("input-valid");
                updateSelectStyle($semester);
            }
            $hint.text("Lateral entry students are eligible from 3rd Semester onwards.");
        } else {
            $semester.find("option").prop("disabled", false);
            $hint.text(
                type === "Regular"
                    ? "All semesters (1st to 8th) are available for Regular admission."
                    : "Select your current enrolled semester."
            );
        }
        updateProgress();
    });

    // Auto-uppercase USN
    $("#usn").on("input", function () {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, "");
    });

    // Digits-only enforcement for phone and PIN fields
    $("#mobile, #guardian_mobile, #pincode").on("input", function () {
        this.value = this.value.replace(/\D/g, "");
    });

    // Pure check (no UI mutation) for progress calculation
    function isFieldFilled(id) {
        if (id === "gender") return $("input[name='gender']:checked").length > 0;
        if (id === "declaration") return $("#declaration").is(":checked");
        if (id === "other_nationality") {
            return $("#nationality").val() !== "Other" || ($("#other_nationality").val() || "").trim() !== "";
        }
        return ($("#" + id).val() || "").trim() !== "";
    }

    const sectionFields = {
        personal: ["name", "dob", "gender", "blood_group", "nationality", "category", "other_nationality"],
        academic: ["usn", "admission_type", "course", "semester", "academic_year", "prev_percentage"],
        contact: ["email", "mobile", "state", "pincode", "address"],
        guardian: ["guardian_name", "guardian_relation", "guardian_mobile"],
        declaration: ["declaration"]
    };

    function updateProgress() {
        let total = 0;
        let filled = 0;

        $.each(sectionFields, function (sec, fields) {
            let secTotal = 0;
            let secFilled = 0;

            $.each(fields, function (_, f) {
                if (f === "other_nationality" && $("#nationality").val() !== "Other") {
                    return;
                }
                secTotal++;
                total++;
                if (isFieldFilled(f)) {
                    secFilled++;
                    filled++;
                }
            });

            const $badge = $("#status-" + sec);
            const $pill = $(".step-pill[data-section='" + sec + "']");
            if (secTotal > 0 && secFilled === secTotal) {
                $badge.text("Completed ✓").addClass("completed");
                $pill.addClass("done");
            } else {
                $badge.text(secFilled + "/" + secTotal + " Done").removeClass("completed");
                $pill.removeClass("done");
            }
        });

        const pct = total > 0 ? Math.round((filled / total) * 100) : 0;
        $("#progress-percent").text(pct + "%");
        $("#progress-fill").css("width", pct + "%");
    }

    // Highlight active quick-nav pill on click
    $(".step-pill").on("click", function () {
        $(".step-pill").removeClass("active");
        $(this).addClass("active");
    });

    // Field-level validators
    function validateField(id) {
        const $el = $("#" + id);
        const val = ($el.val() || "").trim();

        switch (id) {
            case "name":
            case "guardian_name":
                if (val === "") return setError(id, "This field is required.");
                if (!/^[A-Za-z.\s'-]{2,80}$/.test(val)) {
                    return setError(id, "Enter a valid name (letters only, min 2 characters).");
                }
                return setError(id, "");

            case "dob":
                if (val === "") return setError(id, "Date of birth is required.");
                const dobDate = new Date(val);
                const today = new Date();
                let age = today.getFullYear() - dobDate.getFullYear();
                const m = today.getMonth() - dobDate.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < dobDate.getDate())) age--;
                if (isNaN(dobDate.getTime()) || age < 15 || age > 60) {
                    return setError(id, "Student age must be between 15 and 60 years.");
                }
                return setError(id, "");

            case "blood_group":
            case "nationality":
            case "category":
            case "admission_type":
            case "course":
            case "semester":
            case "academic_year":
            case "state":
            case "guardian_relation":
                if (val === "") return setError(id, "Please select an option.");
                return setError(id, "");

            case "other_nationality":
                if ($("#nationality").val() === "Other" && val === "") {
                    return setError(id, "Please specify your nationality.");
                }
                return setError(id, "");

            case "usn":
                if (val === "") return setError(id, "USN is required.");
                if (!/^[A-Z0-9]{8,12}$/.test(val)) {
                    return setError(id, "Enter a valid 8–12 character alphanumeric USN.");
                }
                return setError(id, "");

            case "prev_percentage":
                if (val === "") return setError(id, "Previous qualification score is required.");
                const num = parseFloat(val);
                if (isNaN(num) || num < 0 || num > 100) {
                    return setError(id, "Enter a valid percentage between 0 and 100.");
                }
                return setError(id, "");

            case "email":
                if (val === "") return setError(id, "Email address is required.");
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                    return setError(id, "Enter a valid email address.");
                }
                return setError(id, "");

            case "mobile":
            case "guardian_mobile":
                if (val === "") return setError(id, "Mobile number is required.");
                if (!/^[0-9]{10}$/.test(val)) {
                    return setError(id, "Enter a valid 10-digit mobile number.");
                }
                return setError(id, "");

            case "pincode":
                if (val === "") return setError(id, "PIN code is required.");
                if (!/^[0-9]{6}$/.test(val)) {
                    return setError(id, "Enter a valid 6-digit PIN code.");
                }
                return setError(id, "");

            case "address":
                if (val === "") return setError(id, "Residential address is required.");
                if (val.length < 10) {
                    return setError(id, "Please enter a complete address (min 10 characters).");
                }
                return setError(id, "");

            default:
                return true;
        }
    }

    function validateGender() {
        const checked = $("input[name='gender']:checked").length > 0;
        if (!checked) {
            $("#err-gender").text("Please select a gender.").addClass("visible");
            return false;
        }
        $("#err-gender").text("").removeClass("visible");
        return true;
    }

    function validateDeclaration() {
        if (!$("#declaration").is(":checked")) {
            $("#err-declaration").text("You must agree to the declaration before submitting.").addClass("visible");
            return false;
        }
        $("#err-declaration").text("").removeClass("visible");
        return true;
    }

    // Live validation & progress updates
    const validatedIds = [
        "name", "dob", "blood_group", "nationality", "other_nationality", "category",
        "usn", "admission_type", "course", "semester", "academic_year", "prev_percentage",
        "email", "mobile", "state", "pincode", "address",
        "guardian_name", "guardian_relation", "guardian_mobile"
    ];

    $.each(validatedIds, function (_, id) {
        $("#" + id).on("blur change", function () {
            validateField(id);
            updateProgress();
        }).on("input", updateProgress);
    });

    $("input[name='gender']").on("change", function () {
        validateGender();
        updateProgress();
    });

    $("#declaration").on("change", function () {
        validateDeclaration();
        updateProgress();
    });

    // Form submission validation
    $("#regForm").on("submit", function (event) {
        let allValid = true;

        $.each(validatedIds, function (_, id) {
            if (!validateField(id)) {
                allValid = false;
            }
        });

        if (!validateGender()) allValid = false;
        if (!validateDeclaration()) allValid = false;

        if (!allValid) {
            event.preventDefault();
            const $firstErr = $(".error-msg.visible").first();
            if ($firstErr.length) {
                $("html, body").animate({
                    scrollTop: $firstErr.closest(".form-group, .declaration-section").offset().top - 24
                }, 300);
            }
        }
    });

    // Clean reset handler
    $("#resetBtn").on("click", function () {
        setTimeout(function () {
            $(".input-error, .input-valid").removeClass("input-error input-valid");
            $(".error-msg").text("").removeClass("visible");
            $("#other-nationality-wrap").addClass("hidden");
            $("#other_nationality").prop("required", false);
            $("#course-chip").text("").addClass("hidden");
            $("#semester option").prop("disabled", false);
            $("#semester-hint").text("Select admission type to filter eligible semesters.");
            $("select").each(function () {
                updateSelectStyle($(this));
            });
            updateProgress();
        }, 0);
    });

    // Initial progress state
    updateProgress();

});
