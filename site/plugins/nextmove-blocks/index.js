panel.plugin("nextmove/blocks", {
  blocks: {
    header: {
      data() {
        return {
          siteTitle: "NEXT MOVE",
          logoUrl: null,
          menuItems: []
        };
      },
      async created() {
        try {
          const data = await this.$api.get("nextmove/header");
          this.siteTitle = data.siteTitle || "NEXT MOVE";
          this.logoUrl = data.logoUrl || null;
          this.menuItems = data.menuItems || [];
        } catch (e) {
          // fallback to defaults
        }
      },
      template: `
        <div class="k-block-type-nm-header" @click="open">
          <div class="k-block-type-nm-header-logo">
            <span
              v-if="logoUrl"
              class="k-block-type-nm-header-logo-mask"
              :style="{ '--logo-url': 'url(' + logoUrl + ')' }"
            >
              <img :src="logoUrl" :alt="siteTitle" />
            </span>
            <span v-else class="k-block-type-nm-header-logo-fallback">
              {{ siteTitle }}
            </span>
          </div>
          <nav v-if="menuItems.length" class="k-block-type-nm-header-menu">
            <span
              v-for="(itemLabel, idx) in menuItems"
              :key="idx"
              class="k-block-type-nm-header-item"
            >
              {{ itemLabel }}
            </span>
          </nav>
        </div>
      `
    },

    hero: {
      computed: {
        imageUrl() {
          const img = this.content.image && this.content.image[0];
          return img ? img.url : null;
        },
        titleText() {
          return this.content.title || "DEATHMATCH";
        }
      },
      template: `
        <div
          class="k-block-type-nm-hero"
          :class="{ 'is-has-image': !!imageUrl }"
          :style="imageUrl ? { backgroundImage: 'url(' + imageUrl + ')' } : {}"
          @click="open"
        >
          <div class="k-block-type-nm-hero-title">{{ titleText }}</div>
        </div>
      `
    },

    "striscia-viola": {
      template: `
        <div class="k-block-type-nm-purple-strip" @click="open"></div>
      `
    },

    "testo-con-immagine": {
      computed: {
        imageUrl() {
          const img = this.content.image && this.content.image[0];
          return img ? img.url : null;
        },
        textPreview() {
          const raw = this.content.text || "Inserisci il testo...";
          const escaped = raw
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;");
          return escaped.replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>");
        }
      },
      template: `
        <div class="k-block-type-nm-text-image" @click="open">
          <div class="k-block-type-nm-text-image-text" v-html="textPreview" />
          <div
            class="k-block-type-nm-text-image-media"
            :style="imageUrl ? { backgroundImage: 'url(' + imageUrl + ')' } : {}"
          />
        </div>
      `
    },

    "classifica": {
      computed: {
        subtitleText() {
          return this.content.subtitle || "CLASSIFICA ULTIMO TORNEO";
        },
        dateText() {
          return this.content.date || "02/12/2026";
        },
        previewRows() {
          const rows = Array.isArray(this.content.rows) && this.content.rows.length
            ? this.content.rows
            : Array.from({ length: 10 }, (_, idx) => ({
                rank: String(idx + 1),
                player: "nome player",
                kill: "00",
                death: "00",
                kd: "0.00",
                win: "0"
              }));
          return rows;
        }
      },
      template: `
        <div class="k-block-type-nm-classifica" @click="open">
          <div class="k-block-type-nm-classifica-head">
            <div class="k-block-type-nm-classifica-subtitle">{{ subtitleText }}</div>
            <div class="k-block-type-nm-classifica-date">{{ dateText }}</div>
          </div>
          <div class="k-block-type-nm-classifica-rows">
            <div
              v-for="(row, idx) in previewRows"
              :key="idx"
              class="k-block-type-nm-classifica-row"
              :class="idx < 3 ? 'is-top' : 'is-rest'"
            >
              <span class="is-rank">{{ row.rank || (idx + 1) }}</span>
              <span class="is-player">{{ row.player || "nome player" }}</span>
              <span>{{ row.kill || "00" }}</span>
              <span>{{ row.death || "00" }}</span>
              <span>{{ row.kd || "0.00" }}</span>
              <span>{{ row.win || "0" }}</span>
            </div>
          </div>
        </div>
      `
    },

    "cta-banner": {
      data() {
        return {
          siteTitle: "NEXT MOVE",
          logoUrl: null
        };
      },
      async created() {
        try {
          const data = await this.$api.get("nextmove/header");
          this.siteTitle = data.siteTitle || "NEXT MOVE";
          this.logoUrl = data.logoUrl || null;
        } catch (e) {
          // fallback to defaults
        }
      },
      computed: {
        bgUrl() {
          const img = this.content.image && this.content.image[0];
          return img ? img.url : null;
        },
        buttonText() {
          return this.content.buttonLabel || "ISCRIVITI AL PROSSIMO DEATHMATCH";
        }
      },
      template: `
        <div
          class="k-block-type-nm-cta-banner"
          :style="bgUrl ? { backgroundImage: 'url(' + bgUrl + ')' } : {}"
          @click="open"
        >
          <div class="k-block-type-nm-cta-banner-inner">
            <span
              v-if="logoUrl"
              class="k-block-type-nm-cta-banner-logo-mask"
              :style="{ '--logo-url': 'url(' + logoUrl + ')' }"
            >
              <img :src="logoUrl" :alt="siteTitle" />
            </span>
            <span v-else class="k-block-type-nm-cta-banner-logo-fallback">
              {{ siteTitle }}
            </span>
            <span class="k-block-type-nm-cta-banner-btn">
              {{ buttonText }}
            </span>
          </div>
        </div>
      `
    },

    button: {
      computed: {
        btnStyle() {
          return this.content.style || "green";
        },
        labelText() {
          return this.content.label || "Pulsante CTA";
        },
        linkText() {
          return this.content.link || "";
        }
      },
      template: `
        <div class="k-block-type-nm-button" @click="open">
          <span class="k-block-type-nm-button-pill" :class="'is-' + btnStyle">
            {{ labelText }}
          </span>
          <span v-if="linkText" class="k-block-type-nm-button-link">
            {{ linkText }}
          </span>
        </div>
      `
    },

    card: {
      computed: {
        imageUrl() {
          const img = this.content.image && this.content.image[0];
          return img ? img.url : null;
        },
        cardStyle() {
          return this.content.style || "white";
        }
      },
      template: `
        <div
          class="k-block-type-nm-card"
          :class="'is-' + cardStyle"
          @click="open"
        >
          <div v-if="imageUrl" class="k-block-type-nm-card-media">
            <img :src="imageUrl" alt="" />
          </div>
          <div class="k-block-type-nm-card-body">
            <span v-if="content.badge" class="k-block-type-nm-card-badge">
              {{ content.badge }}
            </span>
            <div class="k-block-type-nm-card-title">
              {{ content.title || "Titolo card..." }}
            </div>
            <div v-if="content.subtitle" class="k-block-type-nm-card-subtitle">
              {{ content.subtitle }}
            </div>
            <div
              v-if="content.text"
              class="k-block-type-nm-card-text"
              v-html="content.text"
            />
            <div v-if="content.link" class="k-block-type-nm-card-link">
              {{ content.linkLabel || "Scopri di più" }} →
            </div>
          </div>
        </div>
      `
    }
  }
});
