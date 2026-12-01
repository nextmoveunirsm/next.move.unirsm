panel.plugin("nextmove/blocks", {
  fields: {
    "nm-header-preview": {
      props: {
        label: String,
        siteTitle: String,
        logoUrl: String,
        menuItems: {
          type: Array,
          default: () => []
        }
      },
      template: `
        <k-field :label="label" class="k-nm-header-preview-field">
          <div class="k-nm-header-preview">
            <div class="k-nm-header-preview-logo">
              <span
                v-if="logoUrl"
                class="k-nm-header-preview-logo-mask"
                :style="{ '--logo-url': 'url(' + logoUrl + ')' }"
              >
                <img :src="logoUrl" :alt="siteTitle || 'NEXT MOVE'" />
              </span>
              <span v-else class="k-nm-header-preview-logo-fallback">
                {{ siteTitle || "NEXT MOVE" }}
              </span>
            </div>
            <nav v-if="menuItems && menuItems.length" class="k-nm-header-preview-menu">
              <span
                v-for="(itemLabel, idx) in menuItems"
                :key="idx"
                class="k-nm-header-preview-item"
              >
                {{ itemLabel }}
              </span>
            </nav>
          </div>
        </k-field>
      `
    }
  },

  blocks: {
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
