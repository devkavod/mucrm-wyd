document.addEventListener("alpine:init", () => {
  Alpine.data("eventTimers", (events, eventsDays) => ({
    daysOfWeek: [
      "domingo",
      "segunda",
      "terça",
      "quarta",
      "quinta",
      "sexta",
      "sábado",
    ],

    events: events || [],
    eventsDays: eventsDays || [],

    dailyList: [],
    weeklyList: [],

    start() {
      this.updateTimers();
      setInterval(() => this.updateTimers(), 1000);
    },

    getCurrentTime(offset = -3) {
      const now = new Date();
      const utc = now.getTime() + now.getTimezoneOffset() * 60000;
      return new Date(utc + offset * 3600000);
    },

    toSeconds(hours, minutes, seconds = 0) {
      return hours * 3600 + minutes * 60 + seconds;
    },

    formatCountdown(diff, includeDays = false) {
      const days = Math.floor(diff / 86400);
      diff %= 86400;
      const hours = Math.floor(diff / 3600);
      diff %= 3600;
      const minutes = Math.floor(diff / 60);
      const seconds = diff % 60;

      if (includeDays && days > 0) {
        return `${days}d ${hours}h ${minutes}m ${seconds}s`;
      }
      return `${hours}:${String(minutes).padStart(2, "0")}:${String(seconds).padStart(2, "0")}`;
    },

    parseTime(value) {
      const raw = Array.isArray(value) ? value[0] : value;
      const text = String(raw ?? "00:00");
      const parts = text.includes(":") ? text.split(":") : ["0", "0"];
      const hours = Number(parts[0]) || 0;
      const minutes = Number(parts[1]) || 0;
      return [hours, minutes];
    },

    normalizeTimes(times) {
      if (!Array.isArray(times)) return [];
      return times
        .map((time) => String(time ?? ""))
        .filter((time) => time.includes(":"));
    },

    activeEvents(list) {
      return (Array.isArray(list) ? list : []).filter(
        (event) =>
          event &&
          event.active !== false &&
          this.normalizeTimes(event.times).length > 0,
      );
    },

    updateTimers() {
      const now = this.getCurrentTime();
      const currentTimeInSeconds = this.toSeconds(
        now.getHours(),
        now.getMinutes(),
        now.getSeconds(),
      );
      const currentDay = now.getDay();

      this.dailyList = this.activeEvents(this.events).map((event) => {
        let nextTime = null;
        let diff = null;
        const times = this.normalizeTimes(event.times);

        for (const time of times) {
          const [hours, minutes] = this.parseTime(time);
          const eventTimeInSeconds = this.toSeconds(hours, minutes);

          if (eventTimeInSeconds > currentTimeInSeconds) {
            nextTime = eventTimeInSeconds;
            diff = nextTime - currentTimeInSeconds;
            break;
          }
        }

        if (!nextTime) {
          const [hours, minutes] = this.parseTime(times[0]);
          nextTime = this.toSeconds(hours, minutes) + 86400;
          diff = nextTime - currentTimeInSeconds;
        }

        return {
          name: event.name,
          countdown: this.formatCountdown(diff),
          diff: diff,
        };
      });

      this.weeklyList = this.activeEvents(this.eventsDays)
        .filter((event) => Array.isArray(event.days) && event.days.length > 0)
        .map((event) => {
          const days = event.days.map(Number);
          const nextEventDay =
            days.find((day) => day >= currentDay) ?? days[0];
          const dayDiff =
            nextEventDay >= currentDay
              ? nextEventDay - currentDay
              : 7 - (currentDay - nextEventDay);

          const nextDate = new Date(now);
          nextDate.setDate(now.getDate() + dayDiff);
          const times = this.normalizeTimes(event.times);
          const [hours, minutes] = this.parseTime(times[0]);

          nextDate.setHours(hours, minutes, 0);
          let diff = Math.floor((nextDate - now) / 1000);

          if (diff < 0) {
            diff += 7 * 86400;
          }

          return {
            name: event.name,
            dayName: this.daysOfWeek[nextEventDay],
            countdown: this.formatCountdown(diff, true),
            diff: diff,
          };
        });
    },
  }));
});
